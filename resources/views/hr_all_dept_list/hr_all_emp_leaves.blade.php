@extends('layout.main')
@section('title','Employee Leave Balance')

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
            <h4 class="text-themecolor">Employee Leave Balance</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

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

            {{--<div class="card">
                <div class="card-body">
                    <h4 class="card-title">Leaves</h4>
                    <div class="table-responsive">
                        <table class="table color-bordered-table success-bordered-table">
                            <thead>
                            <tr>
                                <th>Casual</th>
                                <th>Earned</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>1</td>
                                <td>1</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>--}}


            <div class="card">
                <div class="card-body p-b-0">
                    <h4 class="card-title">Leave Balance Form</h4>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" action="{{ route('hr-dept-all-emp-leaves-save') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label>Emp ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" name="emp_id" placeholder="Username" aria-label="Username" value="{{request('id')}}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Casual Leave (Current Bal)</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" aria-label="Casual Leave" value="{{$getEmpLeavesBalance->casual_leave}}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Casual Leave</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="casual_leave" placeholder="Casual Leave" aria-label="Casual Leave" value="" aria-describedby="basic-addon11"  required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Earned Leave (Current Bal)</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  aria-label="Earned Leave" value="{{$getEmpLeavesBalance->earned_leave}}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Earned Leave</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="earned_leave" placeholder="Earned Leave" aria-label="Earned Leave" value="" aria-describedby="basic-addon11" max="180" required>
                                                </div>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <div class="row">

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Duty Leave (Current Bal)</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" aria-label="Duty Leave" value="{{$getEmpLeavesBalance->duty_leave}}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Duty Leave</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="duty_leave" placeholder="Duty Leave" aria-label="Duty Leave" value="" aria-describedby="basic-addon11"  required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Compensatory Leave (Current Bal)</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" aria-label="Compensatory Leave" value="{{$getEmpLeavesBalance->compensatory_leave}}" aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label>Compensatory Leave</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="compensatory_leave" placeholder="Compensatory Leave" aria-label="Compensatory Leave" value="" aria-describedby="basic-addon11"  required>
                                                </div>
                                            </div>
                                        </div>



                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                    <button type="submit" class="btn btn-dark">Cancel</button>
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

@endsection
