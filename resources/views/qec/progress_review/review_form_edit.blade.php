@extends('layout.main')
@section('title','Research Student Progress Review Form')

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
            <h4 class="text-themecolor">Research Student Progress Review Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Research Student Progress Review Form</li>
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
                    <h4 class="card-title">Research Student Progress Review Form</h4>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('update-review') }}">
                                @CSRF
                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Admission Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="admissionDate" value="{{date('Y-m-d',strtotime($record->admission_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Research Start Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="researchSD" aria-describedby="basic-addon11" value="{{date('Y-m-d',strtotime($record->research_start_date))}}">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Coursework Comp Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="courseworkCD" aria-describedby="basic-addon11" value="{{date('Y-m-d',strtotime($record->coursework_comp_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Number Of Credit Hrs Completed</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="creditHrs" aria-describedby="basic-addon33" value="{{$record->number_of_credit_hrs_completed}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Synopsis Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="synopsisDate" aria-describedby="basic-addon22" value="{{date('Y-m-d',strtotime($record->synopsis_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Cpga Secured</label>
                                            <div class="input-group mb-3">
                                                <input type="text" id="cgpa" class="form-control" name="cgpa" aria-describedby="basic-addon11" value="{{$record->cpga_secured}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Progress Details</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="progressDetails">{{$record->progress_details}}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="eDate">
                                            <label for="exampleInputEmail1">Comments On Supervision</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="supervision">{{$record->comments_on_supervision}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- Row -->


                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Plan Next 6 Months</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="sixMonth">{{$record->plan_next_6_months}}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Comments On Training</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="training">{{$record->comments_on_training}}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Access To Equip</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="accessEquip">{{$record->access_to_equip}}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="eDate">
                                            <label for="exampleInputEmail1">Reseach Material Availibility</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="material">{{$record->reseach_material_availibility}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- Row -->
                                <input type="hidden" name="rowId" value="{{request('id')}}">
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
