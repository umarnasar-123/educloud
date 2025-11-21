@extends('layout.main')
@section('title','Edit Course')

@section('main')
    <style>


        /*.frmSearch {*/
        /*    border: 1px solid #a8d4b1;*/
        /*    !*background-color: #c6f7d0;*!*/
        /*    margin: 2px 0px;*/
        /*    padding: 40px;*/
        /*    border-radius: 4px;*/
        /*}*/

        #country-list {
            float: left;
            list-style: none;
            margin-top: -3px;
            padding: 0;
            width: 390px;
            position: absolute;
            z-index: 99 !important;
            overflow-y: scroll;
            height: 200px;
        }

        #country-list li {
            padding: 10px;
            background: #f0f0f0;
            border-bottom: #bbb9b9 1px solid;
        }

        #country-list li:hover {
            background: #ece3d2;
            cursor: pointer;
        }

        #search-box {
            padding: 10px;
            border: #a8d4b1 1px solid;
            border-radius: 4px;
        }

        /* Style for the modal container */
        .modal-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        /* Style for the modal content */
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            max-width: 80%;
        }
        .modal-content .modal-head{
            width: 100%;
            text-align: end;
        }
       .modal-head button{
            background-color: unset!important;
            outline: none!important;
           border: 0;
           font-size: 16px;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Course</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('courses-list')}}">Course List</a></li>
                    <li class="breadcrumb-item active">Edit Course</li>


                </ol>
            </div>
        </div>
    </div>
    </div>
    <div class="row">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12 ">


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Course</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('courses-edit-post', $course->course_id)}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Course ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="course_id" value="{{$course->course_id}}" readonly required
                                               class="form-control" placeholder="New Course ID">
                                    </div>
                                </div>
                                @if( $errors->first('course_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_id') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Course Code</label>
                                    <div class="input-group mb-3">

                                        <input type="text" name="course_code" minlength="1" maxlength="20" required
                                               class="form-control" placeholder="New Course Code" value="{{$course->course_code}}">

                                    </div>
                                </div>
                                @if( $errors->first('course_code') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_code') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Course Title</label>

                                        <div class="frmSearch">
                                            <input type="text" id="search-box"  class="form-control" required name="course_title" placeholder="New course title" value="{{$course->course_title}}" />
                                            <div id="suggesstion-box"></div>
                                        </div>


                                </div>
                                @if( $errors->first('course_title') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_title') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">

                                    <label>Theory Or Lab</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="thy_or_lab" required>
                                            <option value="" selected disabled>Select</option>
                                            <option value="Theory" {{$course->thy_or_lab === 'Theory' ? 'selected' : ''}}>Theory</option>
                                            <option value="Lab" {{$course->thy_or_lab === 'Lab' ? 'selected' : ''}}>Lab</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('thy_or_lab') )
                                    <div class="text-danger">
                                        {{ $errors->first('thy_or_lab') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Course Type</label>
                                    <select class="form-control custom-select" name="course_type" required>
                                        <option value="" selected disabled>Select</option>
                                        <option value="Core" {{$course->course_type === 'Core' ? 'selected' : ''}}>Core</option>
                                        <option value="Elective" {{$course->course_type === 'Elective' ? 'selected' : ''}}>Elective</option>
                                        <option value="Other Elective" {{$course->course_type === 'Other Elective' ? 'selected' : ''}}>Other Elective</option>
                                        <option value="Group" {{$course->course_type === 'Group' ? 'selected' : ''}}>Group</option>
                                        <option value="Non Credit Hours" {{$course->course_type === 'Non Credit Hours' ? 'selected' : ''}}>Non Credit Hours</option>
                                    </select>
                                </div>
                                @if( $errors->first('course_type') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_type') }}
                                    </div>
                                @endif


                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Without Fee Course</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="without_fee_course" required>
                                            <option value="" selected disabled>Select</option>
                                            <option value="Y" {{$course->without_fee_course === 'Y' ? 'selected' : ''}}>Y</option>
                                            <option value="N" {{$course->without_fee_course === 'N' ? 'selected' : ''}}>N</option>
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('without_fee_course') )
                                    <div class="text-danger">
                                        {{ $errors->first('without_fee_course') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Credit Hrs</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="credit_hrs" id="intTextBox1" required
                                               class="form-control" placeholder="Credit Hrs" value="{{$course->credit_hrs }}">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('credit_hrs') )
                                    <div class="text-danger">
                                        {{ $errors->first('credit_hrs') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Hrs</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="contact_hrs" id="intTextBox2" 
                                               class="form-control" placeholder="Contact Hrs" value="{{$course->contact_hrs }}">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('contact_hrs') )
                                    <div class="text-danger">
                                        {{ $errors->first('contact_hrs') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Total Marks</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="tot_marks" id="intTextBox3" required
                                               class="form-control" placeholder="Total marks" value="{{$course->total_marks }}">
                                    </div>
                                </div>
                                @if( $errors->first('tot_marks') )
                                    <div class="text-danger">
                                        {{ $errors->first('tot_marks') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">

                                <div class="form-group">
                                    <label>Parent ID</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="parent_id"  class="form-control"
                                               placeholder="Parent ID" value="{{$course->parent_id}}">
                                    </div>
                                </div>
                                @if( $errors->first('parent_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('parent_id') }}
                                    </div>
                                @endif
                            </div>
{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Parent Title</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <input type="text" name="parent_title" required class="form-control"--}}
{{--                                               placeholder="Parent title" value="{{$course->parent_title }}">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('parent_title') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('parent_title') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Faculty ID</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select" name="faculty_id" required>
                                            <option value="">Select</option>
                                            @foreach($faculty as $val)
                                                <option value="{{$val->faculty_id}}" {{$course->faculty_id === $val->faculty_id ? 'selected' : ''}}>{{$val->faculty}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('faculty_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('faculty_id') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12 text-right">
                        <a href="{{route('courses-list')}}" class="btn btn-dark mr-2 ml-auto">Exit</a>
                        <a href="{{ route('courses-delete', ['id' => $course->course_id]) }}" class="btn btn-danger mr-2 ml-auto" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                            <button type="submit" class="btn btn-success mr-2">Apply changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-5" role="tablist">
                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_preReq=active" class="nav-link {{isset($_GET['course_preReq']) && $_GET['course_preReq'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600" >Course PreReq</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_reflect=active" class="nav-link {{isset($_GET['course_reflect']) && $_GET['course_reflect'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600" >Course Reflect In</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_clo=active"  class="nav-link {{isset($_GET['course_clo']) && $_GET['course_clo'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600" >Course Learning Outcomes (CLO)</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_po=active" class="nav-link {{isset($_GET['course_po']) && $_GET['course_po'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600">CLO To PLO Mapping</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_objective=active" class="nav-link {{isset($_GET['course_objective']) && $_GET['course_objective'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600">Course Objective</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('courses-edit', $course->course_id)}}?course_outline=active" class="nav-link {{isset($_GET['course_outline']) && $_GET['course_outline'] == 'active' ? 'active' : ''}}" style="font-size: 16px;font-weight: 600" >Course Outline</a>
                        </li>


                    </ul><!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane {{isset($_GET['course_preReq']) && $_GET['course_preReq'] == 'active' ? 'active' : ''}}" id="tabs-1" role="tabpanel">

                            <form action="{{route('courses-add-pre-req-post')}}" method="POST" class="w-25">
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="course_id" value="{{$course->course_id}}">
                                </div>
                                <div class="form-group">
                                    <label for="">PreReq Course ID: </label>
                                    <input type="text" class="form-control" name="prerequisite_course_id" value="" placeholder="PreReq Course ID:" required>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary mb-3">Add PreReq</button>
                                </div>
                            </form>

                            <table class="table">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Prereq Course ID</th>
                                    <th scope="col">Course Code	</th>
                                    <th scope="col">Title</th>
                                    <th style="text-align: center;" scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_pre_courses as $key=>$item)
                                <tr>
                                    <th scope="row">{{++$key}}</th>
                                    <td>{{$item->course_id}}</td>
                                    <td>{{$item->course_code}}</td>
                                    <td>{{$item->course_title}}</td>
                                    <form action="{{route('delete-courses-prereq')}}" method="get" class="w-25">
                                        @csrf
                                        <input type="hidden" name="course_id" value="{{$item->course_id}}">
                                    <td style="text-align: center;"><input onclick="return confirm('Are you sure?')" class="btn btn-danger" type="submit" value="Delete"></td>
                                    </form>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane {{isset($_GET['course_reflect']) && $_GET['course_reflect'] == 'active' ? 'active' : ''}}" id="tabs-2" role="tabpanel">
                            <table class="table" id="example23">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Course ID</th>
                                    <th scope="col">Batch</th>
                                    <th scope="col">In Batch Plan Semester</th>
                                    <th scope="col">Batch Curent Semester</th>
                                    {{--                                    <th scope="col">Action</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($course_reflect_in as $key=>$item)
                                    <tr>
                                        <th scope="row">{{$item->course_id}}</th>
                                        <td>{{$item->batch}}</td>
                                        <td>{{$item->in_batch_plan_semester}}</td>
                                        <td>{{$item->batch_curent_semester}}</td>
                                        {{--                                    <td>@mdo</td>--}}
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane {{isset($_GET['course_clo']) && $_GET['course_clo'] == 'active' ? 'active' : ''}}" id="tabs-4" role="tabpanel">
                            <table class="table">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">CO ID</th>
                                    <th scope="col">CO Description</th>
                                    <th style="text-align: end"><button class="btn btn-primary btn-sm" onclick="openModal('addOutcome')">Add Outcome</button></th>
                                    {{--                                    <th scope="col">Action</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($course_learning_outcomes as $key=>$item)
                                    <tr>
                                        <td>{{$item->co_id}}</td>
                                        <td>{{$item->co_description}}</td>
                                        <td style="text-align: end"><button onclick="editModalOpen('editOutcome', `{{$item->row_id}}`, `{{$item->co_id}}`, `{{$item->co_description}}`)" class="btn btn-primary btn-sm">Edit Outcome</button></td>
                                        {{--                                    <td>@mdo</td>--}}
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane {{isset($_GET['course_po']) && $_GET['course_po'] == 'active' ? 'active' : ''}}" id="tabs-5" role="tabpanel">
                            @php
                                $po_values = array(
                                    'C1',
                                    'C2',
                                    'C3',
                                    'C4',
                                    'C5',
                                    'C6',
                                    'A1',
                                    'A2',
                                    'A3',
                                    'A4',
                                    'A5',
                                    'P1',
                                    'P2',
                                    'P3',
                                    'P4',
                                    'P5',
                                    'P6',
                                    'P7',
                                )
                            @endphp
                            <table class="table">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col">CLO</th>
                                    <th scope="col">Learning Outcomes</th>
                                    <th scope="col">PLO1</th>
                                    <th scope="col">PLO2</th>
                                    <th scope="col">PLO3</th>
                                    <th scope="col">PLO4</th>
                                    <th scope="col">PLO5</th>
                                    <th scope="col">PLO6</th>
                                    <th scope="col">PLO7</th>
                                    <th scope="col">PLO8</th>
                                    <th scope="col">PLO9</th>
                                    <th scope="col">PL10</th>
                                    <th scope="col">PL11</th>
                                    <th scope="col">PL12</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($co_to_po_mapping as $key=>$item)
                                    <tr>
                                        <td>{{$item->co_id}}</td>
                                        <td>{{$item->co_description}}</td>
                                        <td>
                                            <select name="po1domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po1domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                <option value="{{$po_value}}" {{$item->po1domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po2domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po2domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po2domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po3domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po3domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po3domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po4domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po4domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po4domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po5domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po5domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po5domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po6domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po6domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po6domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po7domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po7domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po7domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po8domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po8domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po8domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po9domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po9domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po9domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po10domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po10domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po10domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po11domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po11domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po11domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="po12domainid" id="" onchange="updatePo(this.value, '{{$item->row_id}}', 'po12domainid')">
                                                <option value=""></option>
                                                @foreach($po_values as $po_value)
                                                    <option value="{{$po_value}}" {{$item->po12domainid == $po_value ? 'selected' : ''}}>{{$po_value}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane {{isset($_GET['course_objective']) && $_GET['course_objective'] == 'active' ? 'active' : ''}}" id="tabs-3" role="tabpanel">
                            <form action="{{route('courses-update-course-objective')}}" method="POST">
                                @csrf
                                <input type="hidden" name="course_id" value="{{$course->course_id}}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Course Objective</label>
                                            <textarea class="form-control" name="course_objectives" id="" rows="6" placeholder="Course Objective">{{$course->course_objectives}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Course Topics / Major Contents</label>
                                            <textarea class="form-control" name="course_topics" id="" rows="6" placeholder="Course Objective">{{$course->course_topics}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Recommended Book</label>
                                            <textarea class="form-control" name="recomended_books" id="" rows="6" placeholder="Recommended Book">{{$course->recomended_books}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Delivery Methods</label>
                                            <textarea class="form-control" name="delivery_methods" id="" rows="6" placeholder="Delivery Methods">{{$course->delivery_methods}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Assessment Methods</label>
                                            <textarea class="form-control" name="assessment_methods" id="" rows="6" placeholder="Assessment Methods">{{$course->assessment_methods}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane {{isset($_GET['course_outline']) && $_GET['course_outline'] == 'active' ? 'active' : ''}}" id="tabs-6" role="tabpanel">
                            <form action="{{route('courses-update-course-objective')}}" method="POST">
                                @csrf
                                <input type="hidden" name="course_id" value="{{$course->course_id}}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Course Objective</label>
                                            <textarea class="form-control" name="course_objectives" id="" rows="6" placeholder="Course Objective">{{$course->course_objectives}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Course Topics / Major Contents</label>
                                            <textarea class="form-control" name="course_topics" id="" rows="6" placeholder="Course Objective">{{$course->course_topics}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Recommended Book</label>
                                            <textarea class="form-control" name="recomended_books" id="" rows="6" placeholder="Recommended Book">{{$course->recomended_books}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Delivery Methods</label>
                                            <textarea class="form-control" name="delivery_methods" id="" rows="6" placeholder="Delivery Methods">{{$course->delivery_methods}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Assessment Methods</label>
                                            <textarea class="form-control" name="assessment_methods" id="" rows="6" placeholder="Assessment Methods">{{$course->assessment_methods}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-right">
                                        
                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>




                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal 1 -->
    <div id="addOutcome" class="modal-container">
        <div class="modal-content">
            <div class="modal-head d-flex w-100">
                <h4>Course Outcomes</h4>
{{--                <div style="text-align: left;">--}}
{{--                </div>--}}
{{--                    <button style="text-align: right;" onclick="closeModal('addOutcome')">x</button>--}}
{{--                <div style="text-align: right;">--}}
{{--                </div>--}}

                <hr>
            </div>
            <form action="{{route('courses-create-outcome')}}" method="POST">
                @csrf
                <table class="table">
                <thead class="thead-dark">
                <tr>
                    <th scope="col" style="width:20%">CLO</th>
                    <th scope="col">Learning Outcomes</th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width:20%">
                            <select name="CO_ID" id="" required>
                                <option value=""></option>
                                <option value="CLO-1">CLO-1</option>
                                <option value="CLO-2">CLO-2</option>
                                <option value="CLO-3">CLO-3</option>
                                <option value="CLO-4">CLO-4</option>
                                <option value="CLO-5">CLO-5</option>
                                <option value="CLO-6">CLO-6</option>
                                <option value="CLO-7">CLO-7</option>
                                <option value="CLO-8">CLO-8</option>
                                <option value="CLO-9">CLO-9</option>
                                <option value="CLO-10">CLO-10</option>
                                <option value="CLO-11">CLO-11</option>
                                <option value="CLO-12">CLO-12</option>
                                <option value="CLO-13">CLO-13</option>
                                <option value="CLO-14">CLO-14</option>
                                <option value="CLO-15">CLO-15</option>
                            </select>
                        </td>
                        <td>
                            <textarea name="CO_DESCRIPTION" id="" class="form-control" rows="3" required></textarea>
                        </td>
                    </tr>
                </tbody>
            </table>
                <div style="text-align: end">
                    <input type="hidden" name="course_id" value="{{$course->course_id}}">
                    <button class="btn btn-secondary" onclick="closeModal('addOutcome')">Close</button>
                    <button class="btn btn-primary" onclick="closeModal('addOutcome')">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editOutcome" class="modal-container">
        <div class="modal-content">
            <div class="modal-head d-flex w-100">
                <h4>Edit Course Outcomes</h4>
                {{--                <div style="text-align: left;">--}}
                {{--                </div>--}}
                {{--                    <button style="text-align: right;" onclick="closeModal('addOutcome')">x</button>--}}
                {{--                <div style="text-align: right;">--}}
                {{--                </div>--}}

                <hr>
            </div>
            <form action="{{route('courses-edit-outcome')}}" method="POST">
                @csrf
                <table class="table">
                    <thead class="thead-dark">
                    <tr>
                        <th scope="col" style="width:20%">CLO</th>
                        <th scope="col">Learning Outcomes</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td style="width:20%">
                            <select name="CO_ID" id="CO_ID" required>
                                <option value=""></option>
                                <option value="CLO-1">CLO-1</option>
                                <option value="CLO-2">CLO-2</option>
                                <option value="CLO-3">CLO-3</option>
                                <option value="CLO-4">CLO-4</option>
                                <option value="CLO-5">CLO-5</option>
                                <option value="CLO-6">CLO-6</option>
                                <option value="CLO-7">CLO-7</option>
                                <option value="CLO-8">CLO-8</option>
                                <option value="CLO-9">CLO-9</option>
                                <option value="CLO-10">CLO-10</option>
                                <option value="CLO-11">CLO-11</option>
                                <option value="CLO-12">CLO-12</option>
                                <option value="CLO-13">CLO-13</option>
                                <option value="CLO-14">CLO-14</option>
                                <option value="CLO-15">CLO-15</option>
                            </select>
                        </td>
                        <td>
                            <textarea name="CO_DESCRIPTION" id="CO_DESCRIPTION" class="form-control" rows="3" required></textarea>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div style="text-align: end">
                    <input type="hidden" name="course_id" value="{{$course->course_id}}">
                    <input type="hidden" name="row_id" id="row_id" required>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editOutcome')">Close</button>
                    <button class="btn btn-primary" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('script')
    <script>
        $('#example23').DataTable({
            responsive: true,
            order: [[1, 'desc']],
            'lengthMenu': [[10, 25, 50,100, -1], [10, 25, 50,100, "All"]],
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });
        // Restricts input for each element in the set of matched elements to the given inputFilter.
        (function ($) {
            $.fn.inputFilter = function (callback, errMsg) {
                return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function (e) {
                    if (callback(this.value)) {
                        // Accepted value
                        if (["keydown", "mousedown", "focusout"].indexOf(e.type) >= 0) {
                            $(this).removeClass("input-error");
                            this.setCustomValidity("");
                        }
                        this.oldValue = this.value;
                        this.oldSelectionStart = this.selectionStart;
                        this.oldSelectionEnd = this.selectionEnd;
                    } else if (this.hasOwnProperty("oldValue")) {
                        // Rejected value - restore the previous one
                        $(this).addClass("input-error");
                        this.setCustomValidity(errMsg);
                        this.reportValidity();
                        this.value = this.oldValue;
                        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                    } else {
                        // Rejected value - nothing to restore
                        this.value = "";
                    }
                });
            };
        }(jQuery));

        $("#intTextBox1").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $("#intTextBox2").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $("#intTextBox3").inputFilter(function (value) {
            return /^-?\d*$/.test(value);
        }, "Must be an integer");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // AJAX call for autocomplete
        $(document).ready(function() {
            $("#search-box").on('keyup',function() {
                // alert($(this).val());
                $.ajax({
                    type: "POST",
                    url: "{{route('courses-auto-suggest-post')}}",
                    data: 'keyword=' + $(this).val(),
                    beforeSend: function() {
                        $("#search-box").css("background", "#FFF url(LoaderIcon.gif) no-repeat 165px");
                    },
                    success: function(data) {
                        $("#suggesstion-box").show();
                        $("#suggesstion-box").html(data);
                        $("#search-box").css("background", "#FFF");
                    }
                });
            });
        });

        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;

        function updatePo(val, row_id, name){

            fetch('{{route('courses-update-po')}}', {
                method: 'post',
                body: JSON.stringify({val: val, row_id: row_id, name:name}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    if(data == 1) {
                        window.location.reload()
                    }
                }).then(() => {

            })
                .catch(err => console.error(err));

        }

        //To select a country name
        function selectCountry(val) {
            $("#search-box").val(val);
            $("#suggesstion-box").hide();
        }



        // Function to open the modal using the hash in URL
        function openModal(modalId) {
            var modal = document.getElementById(modalId);
            modal.style.display = "flex";
            history.replaceState(null, null, "#" + modalId); // Add #modalId to the URL
        }
      // Function to open the modal using the hash in URL
            function editModalOpen(modalId, editId,co_id,co_description) {
            // alert(editId);
                var modal = document.getElementById(modalId);
                $("#row_id").val(editId)
                $("#CO_DESCRIPTION").val(co_description)
                $('#CO_ID').val(co_id)

                modal.style.display = "flex";
                history.replaceState(null, null, "#" + modalId); // Add #modalId to the URL
            }

        // Function to close the modal
        function closeModal(modalId) {
            var modal = document.getElementById(modalId);
            modal.style.display = "none";
            history.replaceState(null, null, "#"); // Remove the hash from the URL
        }

        // Check if there's a hash in the URL and open the corresponding modal
        window.addEventListener("load", function () {
            var hash = window.location.hash;
            if (hash) {
                var modalId = hash.substring(1); // Remove the '#' from the hash
                openModal(modalId);
            }
        });

    </script>
@endsection
