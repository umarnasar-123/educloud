@extends('layout.main')
@section('title','Reporting List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Approved List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Approved  List</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif
        <div class="card-body">
{{--            <h4 class="card-title">Approved List</h4>--}}
            <ul class="nav nav-tabs customtab2" role="tablist">
                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#approved_list" role="tab" aria-selected="true"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Approved List</span></a> </li>
                <li class="nav-item"> <a class="nav-link " data-toggle="tab" href="#publication" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Publication</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#project" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Projects</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#conferences" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Conferences</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fest" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FEST</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fop" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FOP</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fem" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FEM</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fhms" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FHMS</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fssh" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FSSH</span></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fms" role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">FMS</span></a> </li>
            </ul>
            <div class="tab-content">

                <div class="tab-pane active" id="approved_list" role="tabpanel">
                    <h3>Approved List</h3>
                        <table id="table1"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>


                            </tr>
                            </thead>
                            <tbody>


                            @foreach($approved as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>


                </div>

                <div class="tab-pane " id="publication" role="tabpanel">
                    <div class="p-20">
                        <h3>Publications</h3>
                            <table id="table2"
                                   class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>HURC No</th>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Faculty</th>
                                    <th>Campus</th>
                                    <th>Research Type</th>
                                    <th>Title</th>
                                    <th>Venue Name</th>
                                    <th>Journal Name</th>
                                    <th>Type</th>
                                    <th>Fund Request</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Summary</th>
                                    <th>Attachment</th>
                                    <th>Apply date</th>
                                    <th>HoD Remarks</th>
                                    <th>Dean Remarks</th>
                                    <th>Sub Committee-Level 3 Remarks</th>
                                    <th>HURC-Level 4 Remarks</th>

                                </tr>
                                </thead>
                                <tbody>


                                @foreach($publications as $key => $val)

                                    <tr title="{{$val->id}}">
                                        <td>{{++$key}}</td>
                                        <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                        <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                        <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                        <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                        <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                        <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                        <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                        <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                        <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                        <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                        <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                        <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                        <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                        <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                        <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                        <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                        <td> <?php
                                            if($val->file_path!=null){
                                            $file_name = json_decode($val->file_path);
                                            ?>
                                            @foreach($file_name as $key => $name)

                                                <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                                   target="_blank">{{$name}}</a><br>
                                            @endforeach
                                            <?php
                                            }else{

                                                echo '-';
                                            }
                                            ?></td>

                                        <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                        <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                        <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                        <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                        <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                    </div>
                </div>
                <div class="tab-pane p-20" id="project" role="tabpanel">

                        <h3>Projects</h3>
                        <div class="table-responsive">
                            <table id="table3"
                                   class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>HURC No</th>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Faculty</th>
                                    <th>Campus</th>
                                    <th>Research Type</th>
                                    <th>Title</th>
                                    <th>Venue Name</th>
                                    <th>Journal Name</th>
                                    <th>Type</th>
                                    <th>Fund Request</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Summary</th>
                                    <th>Attachment</th>
                                    <th>Apply date</th>
                                    <th>HoD Remarks</th>
                                    <th>Dean Remarks</th>
                                    <th>Sub Committee-Level 3 Remarks</th>
                                    <th>HURC-Level 4 Remarks</th>

                                </tr>
                                </thead>
                                <tbody>


                                @foreach($projects as $key => $val)

                                    <tr title="{{$val->id}}">
                                        <td>{{++$key}}</td>
                                        <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                        <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                        <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                        <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                        <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                        <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                        <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                        <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                        <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                        <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                        <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                        <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                        <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                        <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                        <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                        <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                        <td> <?php
                                            if($val->file_path!=null){
                                            $file_name = json_decode($val->file_path);
                                            ?>
                                            @foreach($file_name as $key => $name)

                                                <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                                   target="_blank">{{$name}}</a><br>
                                            @endforeach
                                            <?php
                                            }else{

                                                echo '-';
                                            }
                                            ?></td>

                                        <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                        <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                        <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                        <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                        <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>

                </div>
                <div class="tab-pane p-20" id="conferences" role="tabpanel">

                        <h3>Conferences</h3>

                            <table id="table4"
                                   class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>HURC No</th>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Faculty</th>
                                    <th>Campus</th>
                                    <th>Research Type</th>
                                    <th>Title</th>
                                    <th>Venue Name</th>
                                    <th>Journal Name</th>
                                    <th>Type</th>
                                    <th>Fund Request</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Summary</th>
                                    <th>Attachment</th>
                                    <th>Apply date</th>
                                    <th>HoD Remarks</th>
                                    <th>Dean Remarks</th>
                                    <th>Sub Committee-Level 3 Remarks</th>
                                    <th>HURC-Level 4 Remarks</th>

                                </tr>
                                </thead>
                                <tbody>


                                @foreach($projects as $key => $val)

                                    <tr title="{{$val->id}}">
                                        <td>{{++$key}}</td>
                                        <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                        <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                        <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                        <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                        <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                        <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                        <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                        <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                        <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                        <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                        <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                        <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                        <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                        <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                        <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                        <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                        <td> <?php
                                            if($val->file_path!=null){
                                            $file_name = json_decode($val->file_path);
                                            ?>
                                            @foreach($file_name as $key => $name)

                                                <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                                   target="_blank">{{$name}}</a><br>
                                            @endforeach
                                            <?php
                                            }else{

                                                echo '-';
                                            }
                                            ?></td>

                                        <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                        <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                        <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                        <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                        <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>


                </div>
                <div class="tab-pane p-20" id="fest" role="tabpanel">
                    <div class="p-20">
                        <h3>FEST</h3>
                        <table id="table5"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fest as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="tab-pane p-20" id="fop" role="tabpanel">

                    <div class="p-20">
                        <h3>FOP</h3>

                        <table id="table6"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fop as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane p-20" id="fem" role="tabpanel">

                    <div class="p-20">
                        <h3>FEM</h3>

                        <table id="table7"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fem as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane p-20" id="fhms" role="tabpanel">

                    <div class="p-20">
                        <h3>FHMS</h3>

                        <table id="table8"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fhms as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane p-20" id="fssh" role="tabpanel">

                    <div class="p-20">
                        <h3>FSSH</h3>

                        <table id="table9"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fssh as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane p-20" id="fms" role="tabpanel">

                    <div class="p-20">
                        <h3>FMS</h3>

                        <table id="table10"
                               class="display nowrap table table-hover table-striped table-bordered table-responsive"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>HURC No</th>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Faculty</th>
                                <th>Campus</th>
                                <th>Research Type</th>
                                <th>Title</th>
                                <th>Venue Name</th>
                                <th>Journal Name</th>
                                <th>Type</th>
                                <th>Fund Request</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Summary</th>
                                <th>Attachment</th>
                                <th>Apply date</th>
                                <th>HoD Remarks</th>
                                <th>Dean Remarks</th>
                                <th>Sub Committee-Level 3 Remarks</th>
                                <th>HURC-Level 4 Remarks</th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach($fms as $key => $val)

                                <tr title="{{$val->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                                    <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                    <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                    <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                                    <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                                    <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                                    <td>{{isset($val->project) ? $val->project : '-'}}</td>
                                    <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                                    <td>{{isset($val->title) ? $val->title : '-'}}</td>
                                    <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                                    <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                                    <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                                    <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                                    <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                                    <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                                    <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
                                    <td> <?php
                                        if($val->file_path!=null){
                                        $file_name = json_decode($val->file_path);
                                        ?>
                                        @foreach($file_name as $key => $name)

                                            <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                               target="_blank">{{$name}}</a><br>
                                        @endforeach
                                        <?php
                                        }else{

                                            echo '-';
                                        }
                                        ?></td>

                                    <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                                    <td>{{isset($val->level1_remarks) ? $val->level1_remarks:'-'}}</td>
                                    <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td>
                                    <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td>
                                    <td>{{isset($val->level4_remarks) ? $val->level4_remarks:'-'}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>



@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>

        $(document).ready(function() {

            $('#table1').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'asc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                pageLength: 20,

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('#table2').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'asc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('#table3').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'asc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table4').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table5').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table6').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table7').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table8').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        $('#table9').DataTable({
            dom: 'Bfrtip',
            order: [[0, 'asc']],
            responsive: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('#table10').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'asc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        // $('#myTable').DataTable({
        //     responsive: true
        // });




        function approvalForm(id){
            $('#approval_id').val(id);
        }

    </script>

@endsection
