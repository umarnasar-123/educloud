@extends('layout.main')
@section('title','ORIC New Submission')

@section('main')
    <?php

    $userinfo = Session::get('userinfo');
    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
    $emp_project = $userinfo->project;
    $faculty = $userinfo->faculty;
    $faculty_code = $userinfo->faculty_short_name;
    //dd($userinfo);




    //$date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    //    $diffDays = $date->diffInDays($now);
    //    $diffMonth = $date->diffInMonths($now);
    //    $diffYear = $date->diffInYears($now);
    ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">New Submission</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">New Submission</li>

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
                <div class="card-body" style="background: #00800030;">
                    <form id="empForm" class="validation-wizard wizard-circle"
                          action="{{route('oric-new-submission-post')}}" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()

                        <input type="hidden" value="{{$emp_id}}" name="emp_id">
                        <input type="hidden" value="{{$faculty_code}}" name="faculties_code">
                        <h6>Select Article Type</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wfirstName2"> Research Type : </label>
                                        <select class="custom-select form-control " id="ResearchType" required
                                                onchange="" name="research_type">
                                            <option value="">--- Choose ---</option>
                                            <option value="publication">Publication</option>
                                            <option value="projects">Projects</option>
                                            <option value="conference">Conference</option>
                                        </select>
                                    </div>
                                    @if( $errors->first('research_type') )
                                        <div class="text-danger">
                                            {{ $errors->first('research_type') }}
                                        </div>
                                    @endif
                                </div>

                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6>Title</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label id="title">Title:</label>
                                        <input type="text" class="form-control" minlength="1" maxlength="500"
                                               placeholder="Maximum 500 Character" required name="title">

                                    </div>
                                    @if( $errors->first('title') )
                                        <div class="text-danger">
                                            {{ $errors->first('title') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-12" id="venue">
                                    <div class="form-group">
                                        <label id="">Venue Name :</label>
                                        <input type="text" class="form-control" minlength="1" maxlength="500"
                                               placeholder="Venue Name Maximum 500 Character" name="venue_name">

                                    </div>
                                    @if( $errors->first('venue_name') )
                                        <div class="text-danger">
                                            {{ $errors->first('venue_name') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-12" id="journalnameinput">
                                    <div class="form-group">
                                        <label id="journalname">Journal Name :</label>
                                        <input type="text" class="form-control" minlength="1" maxlength="500"
                                               placeholder="Journal Name Maximum 500 Character" name="journal_name">

                                    </div>
                                    @if( $errors->first('journal_name') )
                                        <div class="text-danger">
                                            {{ $errors->first('journal_name') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-12" id="complete_ref">
                                    <div class="form-group">
                                        <label>Complete Reference :</label>
                                        <input type="text" class="form-control multi_author_name" minlength="1" maxlength="500"
                                               placeholder="Like Volume 10, Issue 25, Page no 1 to 50,  500 Character" name="pub_comp_ref">

                                    </div>
                                    @if( $errors->first('pub_comp_ref') )
                                        <div class="text-danger">
                                            {{ $errors->first('pub_comp_ref') }}
                                        </div>
                                    @endif
                                </div>

                                    <div class="table-responsive form-group col-md-12" id="author_names" style="margin-top: 1rem;">
                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "

                                               style="text-align: center;">
                                            <thead>
                                            <tr align="center">
                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);">Add</a>
                                                </td>
                                                <td style="width: 25px;">S.No</td>
                                                <td style="width: 150px;">Author Name</td>

                                                <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                           class="btn btn-xs btn-success"
                                                                           href="javascript:void(0);">
                                                        Add</a></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr id="grid_row_1" data-row_id="1">
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove"
                                                       style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                </td>
                                                <td>
                                                    <input style="min-width: 25px;" type="text"
                                                           class="form-control fpDecimal multi_author_name"
                                                           name="authors[1][sno]"
                                                           value="1"/>
                                                </td>

                                                <td>
                                                    <input style="min-width: 150px;" type="text"
                                                           class="form-control fpDecimal multi_author_name"
                                                           name="authors[1][author_name]"
                                                           value=""/>
                                                </td>

                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove"
                                                       style="height:30px"
                                                       class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>



                            </div>





<div id="all_hide">
                            <h4 class="card-title">NOVELTY</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label id="title">Idea:</label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_novelty_idea">
                                    </div>
                                    @if( $errors->first('pro_novelty_idea') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_novelty_idea') }}
                                        </div>
                                    @endif




                                </div>
                                <div class="col-md-6"> <div class="form-group">
                                        <label id="title">Application/Outcome:</label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_novelty_appli_outcome">
                                    </div>
                                    @if( $errors->first('pro_novelty_appli_outcome') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_novelty_appli_outcome') }}
                                        </div>
                                    @endif</div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label id="title"><b>EXPERTISE/AREA OF RESEARCH (PI & Co-PI):</b></label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_expertise_area">
                                    </div>
                                    @if( $errors->first('pro_expertise_area') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_expertise_area') }}
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <h4 class="card-title">METHODOLOGY</h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label id="title">Suitability of Instrument</label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_suit_instrument">
                                    </div>
                                    @if( $errors->first('pro_suit_instrument') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_suit_instrument') }}
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label id="title">Suitability of Data Analysis Tools</label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_suit_tool">
                                    </div>
                                    @if( $errors->first('pro_suit_tool') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_suit_tool') }}
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label id="title"><b>VIABILITY</b></label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_viability">
                                    </div>
                                    @if( $errors->first('pro_viability') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_viability') }}
                                        </div>
                                    @endif

                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label id="title"><b>NO. OF RELEVANT PUBLICATIONS OWNED BY PI & COPI:</b></label>
                                        <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="100"
                                               placeholder="Maximum 100 Character" required name="pro_no_relevent_pub">
                                    </div>
                                    @if( $errors->first('pro_no_relevent_pub') )
                                        <div class="text-danger">
                                            {{ $errors->first('pro_no_relevent_pub') }}
                                        </div>
                                    @endif

                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-6">

                                        <div class="form-group">
                                            <label class="control-label"><b>ERB APPROVAL REQUIRED</b> </label>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="customRadio1" value="-" required name="pro_era_approval" checked class="custom-control-input">
                                                <label class="custom-control-label" for="customRadio1">N/A</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="customRadio11" value="ERB_APPROVAL_YES" name="pro_era_approval"  class="custom-control-input">
                                                <label class="custom-control-label" for="customRadio11">Yes</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="customRadio22" name="pro_era_approval" value="ERB_APPROVAL_NO" class="custom-control-input">
                                                <label class="custom-control-label" for="customRadio22">No</label>
                                            </div>
                                        </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label class="control-label"><b>COLLABORATIVE RESEARCH</b></label>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio" required name="pro_coll_research" checked value="-"  class="custom-control-input">
                                            <label class="custom-control-label" for="customRadio9">N/A</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio12" name="pro_coll_research"  value="COLLABORATIVE_RESEARCH_Inter-departmental"  class="custom-control-input">
                                            <label class="custom-control-label" for="customRadio12">Inter-departmental</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio23" name="pro_coll_research" value="COLLABORATIVE_RESEARCH_Inter-university" class="custom-control-input">
                                            <label class="custom-control-label" for="customRadio23">Inter-university</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio24" name="pro_coll_research" value="COLLABORATIVE_RESEARCH_Intra-university" class="custom-control-input">
                                            <label class="custom-control-label" for="customRadio24">Intra-university</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio25" name="pro_coll_research" value="COLLABORATIVE_RESEARCH_No_Collaboration" class="custom-control-input">
                                            <label class="custom-control-label" for="customRadio25">No Collaboration</label>
                                        </div>
                                    </div>

                                </div>
                            </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label id="title"><b>SUSTAINABILITY AND CONTINUITY OF THE PROJECT</b></label>
                                            <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="250"
                                                   placeholder="Maximum 250 Character" required name="pro_sustainability_continuity">
                                        </div>
                                        @if( $errors->first('pro_sustainability_continuity') )
                                            <div class="text-danger">
                                                {{ $errors->first('pro_sustainability_continuity') }}
                                            </div>
                                        @endif

                                    </div>
                                </div>

                                <div class="row">
                                    <h4 class="card-title">BENEFIT TO HAMDARD UNIVERSITY</h4>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label id="title">Publications</label>
                                            <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="250"
                                                   placeholder="Maximum 250 Character" required name="pro_bhu_publications">
                                        </div>
                                        @if( $errors->first('pro_bhu_publications') )
                                            <div class="text-danger">
                                                {{ $errors->first('pro_bhu_publications') }}
                                            </div>
                                        @endif

                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label id="title">Economic (Services, Commercialization)</label>
                                            <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="250"
                                                   placeholder="Maximum 250 Character" required name="pro_eco_services_comm">
                                        </div>
                                        @if( $errors->first('pro_eco_services_comm') )
                                            <div class="text-danger">
                                                {{ $errors->first('pro_eco_services_comm') }}
                                            </div>
                                        @endif

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label id="title"><b>BENEFIT TO SOCIETY</b></label>
                                            <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="250"
                                                   placeholder="Maximum 250 Character" required name="pro_benefit_of_society">
                                        </div>
                                        @if( $errors->first('pro_benefit_of_society') )
                                            <div class="text-danger">
                                                {{ $errors->first('pro_benefit_of_society') }}
                                            </div>
                                        @endif

                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label id="title"><b>BUDGET JUSTIFICATION</b></label>
                                            <input type="text" class="form-control pro_remove_req" minlength="1" maxlength="250"
                                                   placeholder="Maximum 250 Character" required name="pro_budget_justi">
                                        </div>
                                        @if( $errors->first('pro_budget_justi') )
                                            <div class="text-danger">
                                                {{ $errors->first('pro_budget_justi') }}
                                            </div>
                                        @endif

                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <label for="wfirstName2">GANT CHART (TIME SCHEDULE) </label>
                                    <textarea id="gant" name="pro_area"></textarea>

                                </div>


</div>


                        </section>
                        <!-- Step 3 -->
                        <h6>Applicant Data</h6>
                        <section>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Applicant Detail</h4>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Employee Name : </label>
                                        <input type="text" class="form-control" readonly value="{{$emp_name}}"
                                               name="emp_name">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Designation : </label>
                                        <select class="custom-select form-control " required name="designation">
                                            <option value="">--- Choose ---</option>
                                            <option value="lecturer">Lecturer</option>
                                            <option value="assistant_professor">Assistant Professor</option>
                                            <option value="associate_professor">Associate Professor</option>
                                            <option value="professor">Professor</option>
                                            <option value="other">Other</option>
                                            {{--                                           @foreach ( $desig  as $de)--}}
                                            {{--                                             <option value="{{ $de->designation }}" {{($emp_desg == $de->designation) ? "selected='true'" : ''}}>{{ $de->designation }}</option>--}}
                                            {{--                                            @endforeach--}}
                                        </select>

                                    </div>
                                    @if( $errors->first('designation') )
                                        <div class="text-danger">
                                            {{ $errors->first('designation') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Department : </label>
                                        <select class="custom-select form-control" name="dept">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $department as $dep)
                                                <option
                                                    value="{{ $dep->department_name }}" {{($emp_dept == $dep->department_name) ? "selected='true'" : ''}}
                                                " >{{ $dep->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if( $errors->first('dept') )
                                        <div class="text-danger">
                                            {{ $errors->first('dept') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Faculty : </label>
                                        <select class="custom-select form-control" name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $facility as $fac )
                                                <option
                                                    value="{{ $fac->faculty }}" {{($faculty ==$fac->faculty) ? "selected='true'" : ''}}
                                                " >{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    @if( $errors->first('faculty') )
                                        <div class="text-danger">
                                            {{ $errors->first('faculty') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="wfirstName2">Project / Campus : </label>
                                        <select class="custom-select form-control" name="project">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $project as $campus )
                                                <option
                                                    value="{{ $campus->project }}" {{($emp_project == $campus->project) ? "selected='true'" : ''}}>{{ $campus->project }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    @if( $errors->first('project') )
                                        <div class="text-danger">
                                            {{ $errors->first('project') }}
                                        </div>
                                    @endif
                                </div>

                            </div>


                            </thead>

                            </table>

                        </section>
                        <!-- Step 4 -->
                        <h6>Financial Assistance</h6>
                        <section>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Amount Detail</h4>
                                    </div>
                                </div>
                            </div>

                            <br>
                            <div class="row">

                                <div class="col-md-2" id="author">
                                    <div class="form-group">
                                        <label for="wfirstName2">1st Author (Optional): </label>
                                        <select class="custom-select form-control" id="1_author" name="1_author">
                                            <option value="">--- Choose ---</option>
                                            <option value="1_author">1st Author</option>
                                            <option value="other">Other</option>

                                        </select>
                                    </div>
                                    @if( $errors->first('1_author') )
                                        <div class="text-danger">
                                            {{ $errors->first('1_author') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-2" id="pub_cate">
                                    <div class="form-group">
                                        <label for="wfirstName2" id="publication_lable">Publication Category: </label>
                                        <select class="custom-select form-control" id="pub_cate_amt_list"
                                                name="pub_category">
                                            <option value="">----Select----</option>
                                            <option value="15000" data-value="Y 15000">Y 15000</option>
                                            <option value="30000" data-value="X 30000">X 30000</option>
                                            <option value="50000" data-value="W 50000">W 50000</option>
                                        </select>
                                    </div>
                                    @if( $errors->first('pub_category') )
                                        <div class="text-danger">
                                            {{ $errors->first('pub_category') }}
                                        </div>
                                    @endif
                                </div>

                                <input type="hidden" id="typeCharacter" name="type_character">


                                <div class="col-md-2" id="publication_cat_amt">
                                    <div class="form-group">
                                        <label for="wfirstName2">Publication Category amount: </label>
                                        <input type="number" class="form-control" min="0" required max="1500000"
                                               readonly minlength="1" maxlength="7" id="pub_cat_amt_set"
                                               name="publication_cat_amt">


                                    </div>
                                    @if( $errors->first('publication_cat_amt') )
                                        <div class="text-danger">
                                            {{ $errors->first('publication_cat_amt') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-2" id="if_1_author">
                                    <div class="form-group">
                                        <label for="wfirstName2">If 1st Author </label>
                                        <input type="number" class="form-control" min="0" required max="1500000"
                                               minlength="1" maxlength="7" id="amt2" value="0" name="1_author">


                                    </div>
                                    @if( $errors->first('1_author') )
                                        <div class="text-danger">
                                            {{ $errors->first('1_author') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wfirstName2">Request Amount: </label>
                                        <input type="number" class="form-control" min="0" required max="1500000"
                                               minlength="1" maxlength="7" id="total_amt" name="fund_request_amt">


                                    </div>
                                    @if( $errors->first('fund_request_amt') )
                                        <div class="text-danger">
                                            {{ $errors->first('fund_request_amt') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3" id="start_date">
                                    <div class="form-group">
                                        <label for="wfirstName2">Start Date : </label>
                                        <input type="date" class="form-control " required name="start_date">

                                    </div>
                                </div>
                                <div class="col-md-3" id="end_date">
                                    <div class="form-group">
                                        <label for="wfirstName2" id="end_date_title">End Date : </label>
                                        <input type="date" class="form-control " name="end_date">
                                    </div>
                                </div>

                                <div id="example-publication">
                                    <h2 style="font-weight: 500">Example</h2>
                                    <h5><b style="font-weight: 500">1: Y</b>(15000 + 60000) <b>Category</b> (Publication
                                        honorarium + publication charges) ,<b>Y</b> (15000) If
                                        Request/Application is not submitted by 1st author.</h5>
                                    <h5><b style="font-weight: 500;font-size: 15px;">*</b> 1st , 2nd and 3rd authors are
                                        eligible for publication honorarium.</h5>
                                    <h5><b style="font-weight: 500;font-size: 15px;">*</b> Only 1st author is eligible
                                        for publication charges and honorarium.</h5>

                                </div>
                            </div>

                            </thead>

                            </table>

                        </section>
                        <!-- Step 5 -->
                        <h6>Proposal/Annexure</h6>
                        <section>
                            <!-- Ajax Qualification Detail Creation Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                        <h4 class="mb-0 text-white">Add Proposal Summary/Attachment</h4>
                                    </div>
                                </div>
                            </div>

                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="wfirstName2" id="attachment">Attachment/Receipt for publication
                                            charges,first page of research paper,HJRS evidence Proposal (Select multiple
                                            attachments): </label>
                                        <input type="file" id="input-file-max-fs" name="file[]" multiple class="dropify"
                                               data-max-file-size="2M"/>
                                        <div id="add_profile_picture_msg" style="color:#ff0033"></div>
                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <label for="wfirstName2">Summary of publication (DOI,ISSN & Link) / For project
                                        (Porject outline & Market scope): </label>
                                    <textarea id="mymce" name="area"></textarea>

                                </div>

                            </div>
                            <br> <br>

                        </section>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <div class="col-lg-12 col-md-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">

                                <h4 class="card-title">ORIC FORM DOWNLOAD HERE</h4>

                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table color-table success-table">
                                <thead>
                                <tr>
                                    <th>S No</th>
                                    <th>Title</th>
                                    <th>File</th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>SAMPLE RESEARCH PROJECT</td>
                                    <td><a href="{{asset(url('/'))}}/public/oric_data/oric_form/sample_res_project.docx"
                                           target="_blank">SAMPLE RESEARCH PROJECT</a></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>RESEARCH PROPOSAL FOR FINANCIAL ASSISTANCE</td>
                                    <td>
                                        <a href="{{asset(url('/'))}}/public/oric_data/oric_form/RESEARCH_PROPOSAL_FOR_FINANCIAL_ASSISTANCE.docx"
                                           target="_blank">RESEARCH PROPOSAL FOR FINANCIAL ASSISTANCE</a></td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>HU-ORIC INDUSTRIAL RESEARCH PROJECT PROPOSAL</td>
                                    <td>
                                        <a href="{{asset(url('/'))}}/public/oric_data/oric_form/HU-ORIC_Industral_Research_Project_Proposal.docx"
                                           target="_blank">HU-ORIC INDUSTRIAL RESEARCH PROJECT PROPOSAL</a></td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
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


        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';

            $html += '<td>';
            $html += '<input style="min-width: 25px;"  type="text" class="form-control fpDecimal multi_author_name"  name="authors[' + $grid_row + '][sno]"  id="course_' + $grid_row + '" value="'+$grid_row+'" />';
            $html += '</td>';

            $html += '<td>';
            $html += '<input style="min-width: 150px;"  type="text" class="form-control fpDecimal multi_author_name"  name="authors[' + $grid_row + '][author_name]" id="course_' + $grid_row + '" value="" />';
            $html += '</td>';


            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });
        function removeRow($obj) {

            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }



        $(document).ready(function () {


            // Basic
            $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

            $("#ResearchType").on('change', function () {

                if (this.value == "publication") {

                    var title_name = 'Publication';

                    $('#journalnameinput').removeClass('d-none');
                    $('#complete_ref').removeClass('d-none');
                    $('#journalname').removeClass('d-none');
                    $('#author_names').removeClass('d-none');
                    $("[name='journal_name']").attr('required', true);
                    $("[name='end_date']").attr('required', true);

                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');

                    $('#start_date').addClass('d-none');
                    $("[name='start_date']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');
                    $('#all_hide').hide();
                    $(".pro_remove_req").removeAttr('required');

                    $("[name='fund_request_amt']").attr('readonly', true);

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

                    $('.multi_author_name').attr('required', true);

                      $('#end_date_title').html('Date of publication :');

                    // $('#if_1_author').addClass('d-none');
                    $('#1_author').on('change', function () {
                        if (this.value == "1_author") {

                            $('#if_1_author').removeClass('d-none');

                        } else {

                            $('#if_1_author').addClass('d-none');

                            setTimeout(function () {
                                var pub_cat_amt_set = $('#pub_cat_amt_set').val();
                                $('#total_amt').val(pub_cat_amt_set);
                            }, 500);

                        }

                    })

                    $("#if_1_author").on('keyup', function () {
                        var pub_cat_amt_set = $("#pub_cat_amt_set").val();
                        var amt2 = $("#amt2").val();

                        var NewValue = eval(pub_cat_amt_set) + eval(amt2);

                        $("#total_amt").val(NewValue);
                    });

                    $('#pub_cate_amt_list').on('change', function () {

                        var dataValue = $('option:selected', this).attr('data-value');
                        $("#typeCharacter").val(dataValue);

                        if (this.value == "15000") {
                            $('input[name=publication_cat_amt]').val('15000');


                        } else if (this.value == "30000") {
                            $('input[name=publication_cat_amt]').val('30000');

                        } else if (this.value == "50000") {
                            $('input[name=publication_cat_amt]').val('50000');

                        } else {
                            $('input[name=publication_cat_amt]').val('');

                        }

                        $('#1_author').on('change', function () {


                            $('input[name=fund_request_amt]').val('');


                        })

                        if ($('#1_author').val() == "1_author") {

                            var amt1 = $('#pub_cat_amt_set').val();
                            var amt2 = $('#amt2').val();

                            var total_amt = eval(amt1) + eval(amt2);

                            $('#total_amt').val(total_amt);
                        } else {

                            var amt1 = $('#pub_cat_amt_set').val();

                            var total_amt = eval(amt1);
                            $('#total_amt').val(total_amt);
                        }


                    })


                } else if (this.value == "projects") {

                    var title_name = 'Projects';


                    $('#attachment').html('Attachment/Receipt for publication charges,first page of research paper,HJRS evidence  Proposal (Select multiple attachments):');
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=title]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=pub_comp_ref]').val('');
                    $('input[name=end_date]').val('');
                    $('input[name=journal_name]').val('');
                    $('#journalnameinput').addClass('d-none');
                    $("[name='journal_name']").removeAttr('required');
                    $("[name='venue_name']").removeAttr('required');
                    $('.multi_author_name').removeAttr('required');
                    $("[name='publication_cat_amt']").removeAttr('required');
                    $("[name='end_date ']").removeAttr('required');
                    $('#all_hide').show();
                    $('#start_date').removeClass('d-none');
                    $('#end_date').removeClass('d-none');
                    $("[name='start_date']").attr('required', true);

                    $("[name='fund_request_amt']").removeAttr('readonly');

                    $('#example-publication').addClass('d-none');
                    $('#author_names').addClass('d-none');

                    $('#pub_cate').addClass('d-none');
                    $('#complete_ref').addClass('d-none');

                    $('#publication_cat_amt').addClass('d-none');

                    $('#if_1_author').addClass('d-none');
                    $('#pub_cate').addClass('d-none');

                    $('#author').addClass('d-none');

                    $('#venue').addClass('d-none');
                    $('#attachment').removeClass('d-none');

                    $('#end_date_title').html('End Date :');


                } else if (this.value == "conference") {

                    var title_name = 'Conference Name:';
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
                    $('#complete_ref').addClass('d-none');
                    $('#author_names').addClass('d-none');
                    $('#author').addClass('d-none');
                    $("[name='fund_request_amt']").attr('readonly', false);
                    $('input[name=fund_request_amt]').val('');
                    $('input[name=venue_name]').val('');
                    $('input[name=start_date]').val('');
                    $('input[name=title]').val('');
                    $('input[name=journal_name]').val('');
                    $('input[name=pub_comp_ref]').val('');
                    $('input[name=end_date]').val('');

                    $('#all_hide').hide();
                    $(".pro_remove_req").removeAttr('required');

                    $("[name='venue_name']").attr('required', true);
                    $("[name='publication_cat_amt']").removeAttr('required', true);
                    $("[name='end_date ']").removeAttr('required', true);
                    $('.multi_author_name').removeAttr('required', true);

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


            if ($("#gant").length > 0) {
                tinymce.init({
                    selector: "textarea#gant",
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
@endsection
