@extends('layout.finance_main')
@section('title','Add Organization')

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
            <h4 class="text-themecolor">Edit Organization</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Organization</li>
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
                    <h4 class="card-title">Edit Organization Form</h4>

                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('update-organization') }}">
                                @CSRF
                                <div class="row">

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Organization Name</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" name="oName" placeholder="Organization Name" aria-label="" aria-describedby="basic-addon11" value="{{$record->organization}}" required maxlength="100">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Organization Title</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" name="oTitle" placeholder="Organization Title" aria-label="" aria-describedby="basic-addon11" value="{{$record->org_title}}" required maxlength="10">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Codes</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" name="codes" placeholder="Codes" aria-label="Codes" aria-describedby="basic-addon11" value="{{$record->org_code}}" required maxlength="10">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Account Status</label>
                                        <div class="input-group mb-3">
                                            <select id="status" name="status" class="form-control custom-select">
                                                <option value="Y">Y</option>
                                                <option value="N">N</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                </div> <!-- Row -->
                                <input type="hidden" name="recordId" value="{{request()->id}}">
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
