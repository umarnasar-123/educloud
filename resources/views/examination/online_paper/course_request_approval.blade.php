@extends('layout.main')
@section('title','Course Request')

@section('main')
    <?php
    $userinfo = Session::get('userinfo');

    $userid=$userinfo->emp_id;
    $user_name=$userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);

    $age=new DateTime($userinfo->initial_joining_date);
    $now=new DateTime();
    $interval=$now->diff($age);
//dd($interval);

    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Course Request</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Course Request</li>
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


            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Course Request Form</h4>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('emp-course-request-submit') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>User ID</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="user_id" placeholder="User ID" aria-label="User ID" value="{{ $user_profile->emp_id }}" aria-describedby="basic-addon33" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Username</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="username" placeholder="Username" aria-label="Username" value="{{ $user_profile->emp_name }}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Course Name / Course ID / Offer No</label>
                                                <select id="course_name" name="course_name" class="form-control custom-select select2" required>
                                                    <option value="">Choose Course</option>
                                                    @foreach ( $active_offerings as $ao )
                                                    <option value="{{ $ao->course_title }} - {{ $ao->course_id }} - {{ $ao->offer_no }}">{{ $ao->course_title }} - {{ $ao->course_id }} - {{ $ao->offer_no }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Employee Name For Approval</label>
                                                <select id="emp_app_id" name="emp_app_id" class="form-control custom-select select2" required>
                                                    <option value="">Choose Employee</option>
                                                    @foreach ( $employees as $e )
                                                        <option value="{{ $e->emp_name }} - {{ $e->emp_id }}">{{ $e->emp_name }} - {{ $e->emp_id }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        {{--<div class="col-md-2" >
                                            <div class="form-group" id="">
                                                <label>Per HR Rate</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="per_hr_rate" placeholder="Per HR Rate" required maxlength="20">
                                                </div>
                                            </div>
                                        </div>--}}




                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')

    <script>


    </script>
@endsection
