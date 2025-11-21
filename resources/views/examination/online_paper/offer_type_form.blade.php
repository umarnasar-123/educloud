@extends('layout.main')
@section('title','Allow Offer Type Attendance')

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
            <h4 class="text-themecolor">Allow Offer Type Attendance</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Allow Offer Type Attendance</li>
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
                    <h4 class="card-title">Allow Offer Type Attendance</h4>

                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('attendance-open-offer-type-save') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label class="control-label">No of Back Days</label>
                                                <input type="text" id="no_of_days" name="no_of_days" class="form-group form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Select Faculty</label>
                                                <select id="" name="offerTypeAllow[faculty]" class="form-control custom-select select2 m-b-10 select2-multiple"  style="width: 100%" multiple="multiple" data-placeholder="Choose">
                                                    <option value="">Select Faculty</option>
                                                    @foreach ( $faculty as $item )
                                                        <option value="{{ $item->faculty_id }}">{{ $item->faculty }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Select Offer Type</label>
                                                <select id="" name="offerTypeAllow[offerType]" class="form-control custom-select select2 m-b-10 select2-multiple"  style="width: 100%" multiple="multiple" data-placeholder="Choose">
                                                    <option value="">Select Offer Type</option>
                                                    @foreach ( $offerType as $item )
                                                        <option value="{{ $item->offer_type }}">{{ $item->offer_type }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Allow Offer Type</button>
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
        $(document).ready(function (){
            $(".select2").select2();
        })

    </script>
@endsection
