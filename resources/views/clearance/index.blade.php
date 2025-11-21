@extends('layout.main')
@section('title', 'Clearance Form')

@section('style')
<style>
    /*form styles*/
    #helpdeskform {
        text-align: center;
        position: relative;
    }
    /*Hide all except first fieldset*/
    #helpdeskform .field2, .field3 {
        display: none;
    }
    /*inputs*/
    #helpdeskform input, #helpdeskform textarea {
        padding: 15px;
        border: 1px solid #ccc;
        border-radius: 3px;
        margin-bottom: 10px;
       
        box-sizing: border-box;
        color: #2C3E50;
        font-size: 13px;
    }
    /*buttons*/
    #helpdeskforms .action-button {
        width: 100px;
        font-weight: bold;
        border: 0 none;
        border-radius: 1px;
        cursor: pointer;
        padding: 10px 5px;
        margin: 10px 5px;
    }
    #helpdeskforms .action-button:hover, #msform .action-button:focus {
        box-shadow: 0 0 0 2px white, 0 0 0 3px #900;
    }
    /*progressbar*/
    #progressbar {
        margin-bottom: 50px;
        overflow: hidden;
        counter-reset: step;
        /*CSS counters to number the steps*/
    }
    #progressbar li {
        list-style-type: none;
        text-transform: uppercase;
        font-size: 10px;
        width: 33%;
        float: left;
        font-size: 12px;
        position: relative;
    }
    #progressbar li:before {
        content: counter(step);
        counter-increment: step;
        width: 20px;
        line-height: 20px;
        display: block;
        font-size: 10px;
        color: #333;
        background: white;
        border-radius: 3px;
        border: 1px solid #333;
        margin: 0 auto 5px auto;
    }
    /*progressbar connectors*/
    #progressbar li:after {
        content:'';
        width: 100%;
        height: 2px;
        background: white;
        position: absolute;
        left: -50%;
        top: 9px;
        z-index: -1;
        /*put it behind the numbers*/
    }
    #progressbar li:first-child:after {
        content: none;
        /*connector not needed before the first step*/
    }
    /*marking active/completed steps nhlbi red*/

    /*The number of the step and the connector before it = nhlbi red*/
    #progressbar li.active:before, #progressbar li.active:after {
        background: #008000cc;
        color: white;
    }
    button.btn.btn-success {
        padding: 10px 45px;
    }
    table.table.q-4-table {
        width: 50%;
    }

    table.table.q-4-table thead tr th {
        border: none;
        outline: none;
    }
    td.width-fs {
        position: absolute;
        left: 10%;
    }
    .table tr > td {
        border:none;
        font-weight: 400;
    }
    .q5-comment{
        width: 75%;
        display: block;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        border-radius: 0 !important;
        position: absolute;
        margin-top: 0rem;
        left: 18%;
    }
    input.qp-comment {
        width: 50%;
        border: none !important;
        border-bottom: 1px solid !important;
        border-radius: 0 !important;
    }
    input.cms-last {
        border: none !important;
        border-bottom: 1px solid !important;
        border-radius: 0 !important;
    }
    .text-left-questions{

        text-align: left;
        margin-left: 20%;
    }
    .other-one{

        margin-top: -1.7rem;
        margin-left: 1rem;
        padding: 0;
    }
    .input-validation-error {
        background-color: #ffeeee;
        outline: 1px solid #ff0000;
    }
</style>
<link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
@endsection

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Clearance Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                     <li class="breadcrumb-item"><a href="{{ route('clearance.show') }}">Clearance Listing</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Clearance Form</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <form id="helpdeskform" action="{{ route('clearance.store') }}" method="POST">
                                    @CSRF
                                    <input type="hidden" name="uuid" value="{{\Str::uuid()}}"/>
                                    <!-- Progress Bar -->
                                    <ul id="progressbar">
                                        <li class="active first">Step</li>
                                        <li class="second">Step</li>
                                        <li class="last">Final Step</li>
                                    </ul>
                                    <fieldset class="field1 current">
                                          
                                        <div class="row justify-content-around text-left">
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Name of Employee:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" id="emp_name" readonly value="{{ auth()->user()->emp_name }}" name="emp_name"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Father Name:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" readonly value="{{ auth()->user()->father_name }}" id="father_name" name="father_name"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Employee No:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="number" readonly name="emp_id" value="{{ auth()->user()->emp_id }}" name="emp_id"
                                                            class="form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Designation:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" name="designation" readonly value="{{ !empty(auth()->user()->designation) ? auth()->user()->designation->designation : '' }}" name=""
                                                            class="form-control">
                                                        @if( !empty(auth()->user()->designation)) 
                                                        <input type="hidden" readonly value="{{ auth()->user()->designation->designation_id }}" name="designation_id" />
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Mobile No:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="number" readonly id="cell_no" name="cell_no" value="{{ auth()->user()->cell_no }}"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Corresponding Address:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" readonly id="permanent_address" name="permanent_address"  value="{{ auth()->user()->permanent_address }}"
                                                            class="form-control">
                                                    </div>
                                                </div>
    
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Last Working Day/Date:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" id="last_working_date" name="last_working_date"
                                                            class="form-control current_date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group" id="">
                                                    <label>Exit Interview Dated</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" id="exit_interview_date" name="exit_interview_date"
                                                            class="form-control current_date">
                                                    </div>
                                                </div>
    
                                            </div>
                                            <div class="col-md-11 d-flex">
                                                
                                                I undertake that there is nothing outstanding in any of the department of
                                                Hamdard University relate to me.
                                                
                                                <span style="margin-left: 2rem;">
                                                    <div class="form-group">
                                                        <label>Date:</label>
                                                        <div class="input-group mb-3">
                                                            <input type="text" id="emp_undertake_date" name="emp_undertake_date" class="form-control current_date" readonly value="{{ \Carbon\Carbon::parse(now()->toDateString())->format('m/d/Y') }}" style="margin-left: 38px;margin-top: -35px;">
                                                        </div>
                                                    </div>
                                                </span>
                                            </div>
                                            
                                        </div>
                                        @if(auth()->user()->clearance_status == null || !auth()->user()->clearance_status)
                                        <button class="next step-1 btn btn-success">Next</button>
                                        @else
                                        <button class=" step-1 btn btn-success" disabled>Submitted</button>
                                        @endif
                                           
                                    </fieldset>
                                    <fieldset class="field2">
                                        <div class="row justify-content-arounds">
                                            {{-- 1st question --}}
                                            <div class="col-md-4">
                                                <p>1. Why are you leaving Hamdard University?</p>
                                                <div class="text-left-questions">
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Retirement"> Retirement
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Accepted New Job"> Accepted New Job
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Relocation"> Relocation
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Personal Interest"> Personal Interest
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Conflict with management"> Conflict with management
                                                    </label> 
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Health"> Health
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Work Conditions"> Work Conditions
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_one" value="Job Dissatisfaction"> Job Dissatisfaction
                                                    </label> 
                                                    <div class="d-flex">
                                                        <label class="d-blocks">Other, please Explain</label>
                                                        <input type="text" class="cms-last p-0 w-50 mx-2" placeholder="write your Explaination (optional)" name="question_one_comment"/> 
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                            {{-- 2nd question --}}
                                            <div class="col-md-4">
                                                <p>2. What did you like the most about your job?</p>
                                                <div class="text-left-questions">
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Task & Objectives"> Task & Objectives
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Autonomy"> Autonomy
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Development prospects"> Development prospects
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Compensation"> Compensation
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Supervisor"> Supervisor
                                                    </label> 
                                                    <label class="d-block">
                                                        <input type="radio" name="question_two" value="Working Conditions"> Working Conditions
                                                    </label>
                                                    <div class="d-flex">
                                                        <label class="d-blocks">Comments</label>
                                                        <input type="text" class="cms-last p-0 w-100 mx-2" placeholder="write your comment (optional)" name="question_two_comment"/> 
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- 3rd question --}}
                                            <div class="col-md-4">
                                                <p>3. What did you like the least about your job? </p>
                                                <div class="text-left-questions">

                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Task & Objectives"> Task & Objectives
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Autonomy"> Autonomy
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Development prospects"> Development prospects
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Compensation"> Compensation
                                                    </label>
                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Supervisor"> Supervisor
                                                    </label> 
                                                    <label class="d-block">
                                                        <input type="radio" name="question_three" value="Working Conditions"> Working Conditions
                                                    </label>
                                                    <div class="d-flex">
                                                        <label class="d-blocks">Comments</label>
                                                        <input type="text" class="cms-last p-0 w-100 mx-2" placeholder="write your comment (optional)" name="question_three_comment"/> 
                                                    </div>
                                                </div>
                                            </div> 
                                        </div> 
                                        <hr class="hr-line"/>
                                        <div class="row">
                                            {{-- 4th question --}}
                                            <div class="d-flex justify-content-around w-100 ">
                                                <p>4. What do you think of your HOD on the following points?</p>

                                                <table class="table q-4-table">
                                                    <thead>
                                                        <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col">Almost Always</th>
                                                        <th scope="col">Usually</th>
                                                        <th scope="col">Sometimes</th>
                                                        <th scope="col">Never</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Was Consistently fair</td>
                                                        <td>  <input type="radio" name="question_four" value="Was Consistently fair"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was Consistently fair"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was Consistently fair"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was Consistently fair"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Provided recognition</td>
                                                        <td>  <input type="radio" name="question_four" value="Provided recognition"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided recognition"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided recognition"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided recognition"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Resolved complaints</td>
                                                        <td>  <input type="radio" name="question_four" value="Resolved complaints"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Resolved complaints"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Resolved complaints"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Resolved complaints"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Was sensitive to employees needs</td>
                                                        <td>  <input type="radio" name="question_four" value="Was sensitive to employees needs"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was sensitive to employees needs"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was sensitive to employees needs"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was sensitive to employees needs"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Provided feedback on perfomance</td>
                                                        <td>  <input type="radio" name="question_four" value="Provided feedback on perfomance"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided feedback on perfomance"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided feedback on perfomance"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Provided feedback on perfomance"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Was receptive to open communication</td>
                                                        <td>  <input type="radio" name="question_four" value="Was receptive to open communication"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was receptive to open communication"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was receptive to open communication"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Was receptive to open communication"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Follow Company's policies</td>
                                                        <td>  <input type="radio" name="question_four" value="Follow Company's policies"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Follow Company's policies"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Follow Company's policies"> </td>
                                                        <td>  <input type="radio" name="question_four" value="Follow Company's policies"> </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div> 

                                        <hr class="hr-line"/>
                                        <div class="row">
                                            {{-- 5th question --}}
                                            <div class="d-flex w-100 justify-content-around">
                                                <p>5. How would you rate the following?</p>
                                                <table class="table q-4-table">
                                                    <thead>
                                                        <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col">Excellent</th>
                                                        <th scope="col">Good</th>
                                                        <th scope="col">Fair</th>
                                                        <th scope="col">Poor</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Cooperative within your division/program</td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative within your division"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative within your division"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative within your division"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative within your division"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Cooperative with other divisions</td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative with other divisions"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative with other divisions"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative with other divisions"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Cooperative with other divisions"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Personal job training</td>
                                                        <td>  <input type="radio" name="question_five" value="Personal job training"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Personal job training"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Resolved complaints"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Personal job training"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Equipment provided (Materials,Resources,Facilities)</td>
                                                        <td>  <input type="radio" name="question_five" value="Equipment provided (Materials,Resources,Facilities)"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Equipment provided (Materials,Resources,Facilities)"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Equipment provided (Materials,Resources,Facilities)"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Equipment provided (Materials,Resources,Facilities)"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">University's perfomance review system</td>
                                                        <td>  <input type="radio" name="question_five" value="University's perfomance review system"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's perfomance review system"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's perfomance review system"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's perfomance review system"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">University's new employee orientation program</td>
                                                        <td>  <input type="radio" name="question_five" value="University's new employee orientation program"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's new employee orientation program"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's new employee orientation program"> </td>
                                                        <td>  <input type="radio" name="question_five" value="University's new employee orientation program"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Rate of pay for your job</td>
                                                        <td>  <input type="radio" name="question_five" value="Rate of pay for your job"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Rate of pay for your job"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Rate of pay for your job"> </td>
                                                        <td>  <input type="radio" name="question_five" value="Rate of pay for your job"> </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="width-fs">Career Development/Advancement oppourtunities</td>
                                                            <td>  <input type="radio" name="question_five" value="Career Development/Advancement oppourtunities"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Career Development/Advancement oppourtunities"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Career Development/Advancement oppourtunities"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Career Development/Advancement oppourtunities"> </td>
                                                        </tr>
                                                        
                                                        <tr>
                                                            <td class="width-fs">Physical working condition</td>
                                                            <td>  <input type="radio" name="question_five" value="Physical working condition"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Physical working condition"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Physical working condition"> </td>
                                                            <td>  <input type="radio" name="question_five" value="Physical working condition"> </td>
                                                        </tr>
                                                        <tr>
                                                        
                                                        <td class="width-fs">Comments</td>
                                                        <td> 
                                                            <input type="text" class="q5-comment p-0" placeholder="write your comment (optional)" name="question_five_comment"> 
                                                        </td>
                                                        
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div> 

                                        <hr class="hr-line"/>
                                        <div class="row justify-content-arounds">
                                            {{--After 5th question --}}
                                            <div class="col-md-12 mt-4">
                                                <p> Was the work you were doing approximately what you expected it to be?</p>
                                                <div class="d-flex justify-content-center mb-3">
                                                    <label class="mx-5">
                                                        <input type="radio" name="you_expected" value="yes" class="form-check-input"> Yes
                                                    </label>
                                                    <label class="mx-5">
                                                        <input type="radio" name="you_expected" value="no" class="form-check-input"> No
                                                    </label>
                                                </div>
                                                <label>Comments:</label>
                                                <input type="text" class="qp-comment p-0 mx-2" placeholder="write your comment (optional)" name="expected_comment"/> 
                                               
                                                <div class="d-flex my-3 justify-content-center">
                                                    <label>Was your work load usuallly:</label>
                                                    <div class="mx-4">
                                                        <label class="mx-3">
                                                            <input type="radio" name="work_load" value="Too heavy" class="form-check-input"> Too heavy
                                                        </label>
                                                        <label class="mx-3">
                                                            <input type="radio" name="work_load" value="About right" class="form-check-input">About right
                                                        </label>
                                                        <label class="mx-3">
                                                            <input type="radio" name="work_load" value="Too light" class="form-check-input"> Too light
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="hr-line"/>
                                        <div class="row justify-content-arounds">
                                            {{--6th question --}}
                                            <div class="col-md-12">
                                                <div class="d-flex justify-content-around">
                                                    <p>6. How do you feel about the employee benefits provided by the university?</p>
                                                    <table class="table q-4-table">
                                                        <thead>
                                                          <tr>
                                                            <th scope="col"></th>
                                                            <th scope="col">Excellent</th>
                                                            <th scope="col">Good</th>
                                                            <th scope="col">Fair</th>
                                                            <th scope="col">Poor</th>
                                                            <th scope="col">No Opinion</th>
                                                          </tr>
                                                        </thead>
                                                        <tbody>
                                                          <tr>
                                                         
                                                            <td class="width-fs">Paid Vacation</td>
                                                            <td>  <input type="radio" name="question_six" value="Paid Vacation"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Paid Vacation"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Paid Vacation"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Paid Vacation"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Paid Vacation"> </td>
                                                          </tr>
                                                          <tr>
                                                         
                                                            <td class="width-fs">Medical Plan</td>
                                                            <td>  <input type="radio" name="question_six" value="Medical Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Medical Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Medical Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Medical Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Medical Plan"> </td>
                                                          </tr>
                                                          <tr>
                                                         
                                                            <td class="width-fs">Sick Leave</td>
                                                            <td>  <input type="radio" name="question_six" value="Sick Leave"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Sick Leave"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Sick Leave"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Sick Leave"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Sick Leave"> </td>
                                                          </tr>
                                                          <tr>
                                                         
                                                            <td class="width-fs">Retirement Plan</td>
                                                            <td>  <input type="radio" name="question_six" value="Retirement Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Retirement Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Retirement Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Retirement Plan"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Retirement Plan"> </td>
                                                          </tr>
                                                          <tr>
                                                         
                                                            <td class="width-fs">Educational assistance</td>
                                                            <td>  <input type="radio" name="question_six" value="Educational assistance"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Educational assistance"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Educational assistance"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Educational assistance"> </td>
                                                            <td>  <input type="radio" name="question_six" value="Educational assistance"> </td>
                                                          </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
    
                                        <button class="previous btn btn-success">Previous</button>&nbsp;&nbsp;
                                        <button class="next step-2 btn btn-success">Next</button>
                                           
                                    </fieldset>
                                    <fieldset class="field3">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <label for="recom">Would you recommend Hamdard University to a friend as a good organization to work for?</label>
                                            </div>
                                            <div class="w-100 my-4">
                                                <label class="mx-3">
                                                    <input type="radio" name="recommendation" value="Most definitely" class="form-check-input">Most definitely
                                                </label>
                                                <label class="mx-3">
                                                    <input type="radio" name="recommendation" value="With reservations" class="form-check-input"> With reservations
                                                </label>
                                                <label class="mx-3">
                                                    <input type="radio" name="recommendation" value="No" class="form-check-input"> No
                                                </label>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="d-block" for="sugget">What suggestions do you have to make Hamdard University a better place for work?</label>
                                                <input type="text" name="suggestion" placeholder="write suggestion" class="form-control w-50 cms-last"/>
                                            </div>
                                            <div class="col-md-6 mx-auto my-3">
                                               <p>
                                                Thank you for taking the time to complete this form. Your input will be used to determine any necessary changes which should be made to achieve the mission of Hamdard University.
                                               </p>
                                            </div>
                                          </div>
                                          <div class="col-md-4 mt-5 mx-auto d-none">
                                            <input type="text" name="acknowledgement" value="--" class="form-control w-75 cms-last"/>
                                            <label class="d-block" for="acknow">Employee Acknowledgement</label>
                                          </div>

                                          <div class="col-md-6 my-5 mx-auto">
                                            <label>Suitable for Rehire</label>
                                            <label class="mx-4">
                                                <input type="radio" name="rehire" value="yes" class="form-check-input"> Yes
                                            </label>
                                            <label class="mx-4">
                                                <input type="radio" name="rehire" value="no" class="form-check-input"> No
                                            </label>
                                          </div>
                                            <div class="col-md-6 mx-auto mb-3 d-none">
                                                <textarea maxlength="500" placeholder="write something" class="emp_remarks form-control" name="rehire_detail" rows="6">--</textarea>
                                            </div>
                                            <div class="col-md-9 txt-limit d-none" style="text-align: end;margin-top: -1rem;">Characters 500</div>
                                            <button class="previous btn btn-success">Previous</button>&nbsp;&nbsp;
                                            <button type="button" class="submit next step-3 btn btn-success">Submit</button>
                                           <input type="hidden" name="faculty_id" value="{{ Session::get('userinfo')->faculty_id }}"/>
                                           <input type="hidden" name="department_id" value="{{ auth()->user()->single_department->department_id }}"/>
                                    </fieldset>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('script')
    <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            $(document).ready(function ($) {
               
                $(document).on('click','.next',function (e) {

                    e.preventDefault();
                    let date_last = $('#last_working_date').val(),
                        date_exit = $('#exit_interview_date').val(),
                        date_undertake = $('#emp_undertake_date').val(),
                        que_1 = $("input[name=question_one]").is(":checked"),
                        que_2 = $("input[name=question_two]").is(":checked"),
                        que_3 = $("input[name=question_three]").is(":checked"),
                        que_4 = $("input[name=question_four]").is(":checked"),
                        que_5 = $("input[name=question_five]").is(":checked"),
                        que_6 = $("input[name=question_six]").is(":checked"),
                        recommend = $("input[name=recommendation]").is(":checked"),
                        rehire = $("input[name=rehire]").is(":checked"),acknowledgement
                        suggestion = $("input[name=suggestion]").val(),
                        acknowledgement = $("input[name=acknowledgement]").val();
                        
                    if(date_last == ''){ $('#last_working_date').addClass('border-danger'); toastr.error('Last working day/date field is required'); }
                    else if(date_exit == ''){ $('#exit_interview_date').addClass('border-danger'); toastr.error('Exit interview dated field is required');}
                    else if(date_undertake == ''){ $('#emp_undertake_date').addClass('border-danger'); toastr.error('I undertake date field is required');}
                    else{

                        if($(this).hasClass('step-1')){
                          
                            $('.next').removeClass('step-1')
                            $('.next').addClass('step-2');

                            $('.current').removeClass('current').hide().next().show().addClass('current');
                            $('#progressbar li.active').next().addClass('active');
                            if ($('#progress')) {};
                        }
                        else if($(this).hasClass('step-2')){

                            if(!que_1) { $('input[name=question_one]').addClass('input-validation-error'); toastr.error('Question 1 is required');}
                            else if(!que_2) { $('input[name=question_two]').addClass('input-validation-error'); toastr.error('Question 2 is required');}
                            else if(!que_3) { $('input[name=question_three]').addClass('input-validation-error'); toastr.error('Question 3 is required');}
                            else if(!que_4) { $('input[name=question_four]').addClass('input-validation-error'); toastr.error('Question 4 is required');}
                            else if(!que_5) { $('input[name=question_five]').addClass('input-validation-error'); toastr.error('Question 5 is required');}
                            else if(!que_6) { $('input[name=question_six]').addClass('input-validation-error'); toastr.error('Question 6 is required');}
                            else{
                               
                                $('.current').removeClass('current').hide().next().show().addClass('current');
                                $('#progressbar li.active').next().addClass('active');
                                if ($('#progress')) {};
                                $('.next').removeClass('step-2')
                                $('.next').addClass('step-3');
                            }
                        }
                        else if($(this).hasClass('step-3')){

                            $('.next').removeClass('step-2')
                            $('.next').addClass('step-3');
                           
                            if(!recommend) { $('input[name=recommendation]').addClass('input-validation-error'); toastr.error('Would you recommend field is required'); }
                            else if(suggestion == '') { $('input[name=suggestion]').addClass('border-danger'); toastr.error('What suggestions field is required'); }
                            // else if(acknowledgement == '') { $('input[name=acknowledgement]').addClass('border-danger'); toastr.error('Employee acknowledgement field is required'); }
                            else if(!rehire) { $('input[name=rehire]').addClass('input-validation-error'); toastr.error('Suitable for Rehire field is required'); }
                            else{

                                $('#helpdeskform').submit();
                            }
                        }
                    }
                   
                });

                $('.previous').click(function (e) {

                    e.preventDefault();

                    if($('.next').hasClass('step-3')){
                      
                        $('.next').removeClass('step-3');
                        $('.next').addClass('step-2');
                    }
                    else if($('.next').hasClass('step-2')){

                        $('.next').removeClass('step-2');
                        $('.next').addClass('step-1');
                    }
                    else if($('.next').hasClass('step-1')){

                        $('.next').removeClass('step-1');
                        $('.next').addClass('step-3');
                    }
                    $('.current').removeClass('current').hide().prev().show().addClass('current');
                    $('#progressbar li.active').removeClass('active').prev().addClass('active');
                });

                $( ".current_date").datepicker({
                    numberOfMonths: 1,
                    showButtonPanel: true,
                    minDate: new Date()
                });

                $('.emp_remarks').on('keyup',function(e){

                    let _this = $(this),
                        typeLength = _this.val().length,
                        maxLen = 500,
                        AmountLeft = maxLen - typeLength;;
                        $('.txt-limit').html('Characters '+AmountLeft);
                    if(typeLength >= maxLen)   $('.txt-limit').css('color','red'); else  $('.txt-limit').css('color','#333')
                });

            });
        </script>


    @endsection