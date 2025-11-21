@extends('layout.super_admin_main')
@section('title','HU Management Dashboard')

@section('super_admin_main')

    <?php
    $userinfo = Session::get('userinfo');
    //dd($userinfo);
    $marital_status=$userinfo->marital_status;
    $gender=$userinfo->gender;
    $userinfo = $userinfo->emp_id;

    ?>
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Dashboard</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
            <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>
        </div>
    </div>
</div>
<!-- ============================================================== -->
<!-- End Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Info box Content -->
<!-- ============================================================== -->



    {{--<div class="row page-titles">--}}
    {{--    <div class="col-md-6 align-self-center">--}}
    {{--        <h4 class="text-themecolor">Dashboard</h4>--}}
    {{--    </div>--}}
    {{--    <div class="col-md-6 align-self-center text-right">--}}
    {{--        <div class="d-flex justify-content-end align-items-center">--}}
    {{--            <ol class="breadcrumb">--}}

    {{--                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>--}}


    {{--                <li class="breadcrumb-item active">Dashboard</li>--}}
    {{--            </ol>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    {{--</div>--}}
<div class="col-lg-12 col-md-12">
{{--    <div class="row">--}}
{{--        <div class="col-12">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <ul id="webticker-5">--}}
{{--                        @foreach($headline as $key => $val)--}}
{{--                            <li><i class="cc BTC"></i><span class="cus-text-info"> Important Note! </span>--}}

{{--                                <span class="cus-text-warning">{{++$key}}:{{$val->description}}</span>--}}
{{--                                @endforeach--}}
{{--                            </li>--}}

{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="row">
        <!-- Column -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="">{{$user_profile->emp_name}} - ({{$user_profile->emp_id}})</h3>
                    <h6 class="card-subtitle">Appointment Status:
                        <div class=" label label-table label-success">{{$user_profile->appointment_nature}}</div>
                    </h6>
                    <h6 class="card-subtitle">
                        @if( $gender =="Female" && $marital_status =="Married")
                            W/O :
                        @elseif( $gender=="Female")
                            D/O :
                        @else
                            Father :
                        @endif

                        {{$user_profile->father_name}}</h6>
                    <h6 class="card-subtitle">Designation: {{$user_profile->designation}}</h6>

                    <div class="row">
                        <div class="col-lg-3 col-md-9 col-sm-6">
                            <div class="white-box text-center" data-aos="fade-down"
                                 data-aos-easing="linear" data-aos-duration="2000"><img
                                    style=" margin-top: 45px;height: 291px;"
                                    class="dashboard_img"
                                    src="{{ @getimagesize (url('/public/profile_images/'.$user_profile->emp_id.'.jpg')) ? (url('/public/profile_images/'.$user_profile->emp_id.'.jpg')) : (asset('/public/profile_images/avatar.png'))}}"
                                    class="img-responsive">
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-9 col-sm-6 empinfo">

                            <h3 class="box-title m-t-40">Personal Information</h3>
                            <div class="table-responsive">
                                <table class="table" data-aos="zoom-out-up" data-aos-easing="ease-out-cubic"
                                       data-aos-duration="2000">
                                    <tbody>
                                    <tr>
                                        <td width="390">Offical Email :</td>
                                        <td> {{$user_profile->official_email}} </td>
                                    </tr>
                                    <tr>
                                        <td>Joining Date :</td>
                                        <td> {{ date('d M Y',strtotime($user_profile->initial_joining_date))}} </td>
                                    </tr>
                                    <tr>
                                        <td>Department :</td>
                                        <td> {{$user_profile->department_name}} </td>
                                    </tr>
                                    <tr>
                                        <td>Head Of Department :</td>
                                        <td>
                                            <div
                                                class=" label label-table label-danger">{{isset($user_profile->hod) ? $user_profile->hod : ''}}</div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>CNIC :</td>
                                        <td> {{$user_profile->nic}} |
                                            <div class=" label label-table label-danger">Expire Date :</div>
                                            <div
                                                class=" label label-table label-warning">{{date('d M Y',strtotime($user_profile->nic_expiry_date))}}</div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Phone :</td>
                                        <td>  {{$user_profile->cell_no}} </td>
                                    </tr>
                                    <tr>
                                        <td>Address :</td>
                                        <td>  {{$user_profile->current_address}} </td>
                                    </tr>
                                    <tr>

                                        @if($vaccine < 1)
                                            <td>COVID19 Vaccination:</td>
                                            <td>
                                                <div class=" label label-table label-danger">Not Vaccinated</div>
                                            </td>
                                        @else
                                            <td>COVID19 Vaccination :</td>
                                            <td>
                                                <div class=" label label-table label-success">Vaccinated</div>
                                            </td>
                                        @endif
                                    </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>



</div>


@endsection
