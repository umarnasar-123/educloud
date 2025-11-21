@extends('layout.main')
@section('title','Admission Dashboard')

@section('main')
    <style>

        /*@page {*/
        /*    size: landscape;*/
        /*}*/
        body {
            zoom: 80%;
            /*writing-mode: tb-rl;*/
        }
    </style>


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Admission Dashboard</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Admission Dashboard</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <hr>
                    <h2><strong>Applicant Reports</strong></h2>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Applicants Today</a>
                                    <div class="text-right"> <span class="text-muted">Total Applicants</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$tot_app_today}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Applicants 7 days</a>
                                    <div class="text-right"> <span class="text-muted">Total Applicants</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$lastSevenDaysRecords}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Applicants this month</a>
                                    <div class="text-right"> <span class="text-muted">Total Applicants</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$currentMonthRecords}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Applicants this Year</a>
                                    <div class="text-right"> <span class="text-muted">Total Applicants</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$currentYearRecords}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <hr>
                    <h2><strong>Admission Reports</strong></h2>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Admissions Today</a>
                                    <div class="text-right"> <span class="text-muted">Total Admissions</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$tot_add_today}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Admissions last 7 days</a>
                                    <div class="text-right"> <span class="text-muted">Total Admissions</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$tot_add_sevend}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <br>
                    <br>
                    <hr>
                    <h2><strong>Comparative Admissions Reports</strong></h2>
                    <hr>
                    @php

                    $tot_add_month_cr=array();
                    foreach ($tot_add_month as $item) {
                       // $sum1 +=$item->cr;
                        if ($item->cr != null || $item->cr != '')
                            array_push($tot_add_month_cr, $item->cr);
                    }

                    $tot_add_this_year_cr=array();
                    foreach ($tot_add_this_year as $item) {
                       // $sum1 +=$item->cr;
                        if ($item->cr != null || $item->cr != '')
                            array_push($tot_add_this_year_cr, $item->cr);
                    }
                     //dd(count($tot_add_month_cr));
                    @endphp
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">This Year Admissions till {{date('d-m-y')}}</a>
                                   <div class="row mt-2">
                                       <div class="col-md-9 text-right">
                                           <span class="text-muted">Total Admissions</span>
                                           <h1 style="font-size: 35px" class="font-light" id="tot_add_this_year"> {{count($tot_add_month)}}</h1>
                                       </div>
                                       <div class="col-md-3 text-right">
                                           <span class="text-muted">Paid</span>
                                               <h1 style="font-size: 35px;color: #057205" > {{count($tot_add_month_cr)}}</h1>
                                       </div>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Last Year Admissions till {{date('d-m')}}-{{date('Y')-1}}</a>
                                    <div class="text-right"> <span class="text-muted">Total Admissions</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$tot_add_month_l_y}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Admissions this year</a>
                                    <div class="row mt-2">
                                        <div class="col-md-9 text-right">
                                            <span class="text-muted">Total Admissions</span>
                                            <h1 style="font-size: 35px" class="font-light"> {{count($tot_add_this_year)}}</h1>
                                        </div>
                                            <div class="col-md-3 text-right">
                                            <span class="text-muted">Paid</span>
                                            <h1 style="font-size: 35px;color: #057205"> {{count($tot_add_this_year_cr)}}</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
                                    <a href="#" style="font-size: 18px" class="card-title">Total Admissions last year</a>
                                    <div class="text-right"> <span class="text-muted">Total Applicants</span>
                                        <h1 style="font-size: 35px" class="font-light"><sup><i class="ti-arrow-up text-success"></i></sup> {{$tot_add_last_year}}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <hr>
                    <h2><strong>Admissions Faculty Wise Report</strong></h2>
                    <hr>
                    <div class="row">
                        @foreach($fac_add as $key=>$item)
                            @php
                            //dd($item[2]);
                             $total_cr_fac = array();
                             foreach ($item[2] as $total_cr) {
                                 //dd($total_cr->cr);
                       // $sum1 +=$item->cr;

                        if ($total_cr->cr != null || $total_cr->cr != '')
                                 array_push($total_cr_fac, $total_cr);

                            }
                             //dd($total_cr_fac);
                            @endphp
                        <div class="col-md-4">
                            <div class="card" style="border: 1px solid #dfdfdf;">
                                <div class="card-body">
{{--                                    <a class="card-title" href="{{route('faculty-wise-admissions')}}?faculty_id={{$item[1]}}" style="font-size: 30px">{{$item[0]}}</a>--}}
                                    <a class="card-title" href="#" style="font-size: 30px">{{$item[0]}}</a>
{{--                                    <div class="text-right">--}}
{{--                                        <span class="text-muted">Total Admissions</span>--}}
{{--                                        <h1 class="font-light" style="font-size: 45px"><sup><i class="ti-arrow-up text-success"></i></sup> {{count($item[2])}}</h1>--}}
{{--                                    </div>--}}

                                    <div class="row mt-2">
                                        <div class="col-md-9 text-right">
                                            <span class="text-muted">Total Admissions</span>
                                            <h1 style="font-size: 35px" class="font-light"> {{count($item[2])}}</h1>
                                        </div>
                                        <div class="col-md-3 text-right">
                                            <span class="text-muted">Paid</span>
                                            <h1 style="font-size: 35px;color: #057205" > {{count($total_cr_fac)}}</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <br>
                    <br>
                    <hr>
                    <h2><strong>Admissions Project Wise Report</strong></h2>
                    <hr>
                    <div class="row">
                        @foreach($project_add as $key=>$item)
                            @php
                                //dd($item[2]);
                                 $total_cr_proj = array();
                                 foreach ($item[2] as $total_cr) {
                                     //dd($total_cr->cr);
                           // $sum1 +=$item->cr;

                            if ($total_cr->cr != null || $total_cr->cr != '')
                                     array_push($total_cr_proj, $total_cr);

                                }
                                 //dd($total_cr_fac);
                            @endphp
                            <div class="col-md-4">
                                <div class="card" style="border: 1px solid #dfdfdf;">
                                    <div class="card-body">
                                        {{--                                    <a class="card-title" href="{{route('faculty-wise-admissions')}}?faculty_id={{$item[1]}}" style="font-size: 30px">{{$item[0]}}</a>--}}
                                        <a class="card-title" href="#" style="font-size: 30px">{{$item[0]}}</a>
                                        {{--                                    <div class="text-right">--}}
                                        {{--                                        <span class="text-muted">Total Admissions</span>--}}
                                        {{--                                        <h1 class="font-light" style="font-size: 45px"><sup><i class="ti-arrow-up text-success"></i></sup> {{count($item[2])}}</h1>--}}
                                        {{--                                    </div>--}}

                                        <div class="row mt-2"><div class="col-md-9 text-right">
                                                <span class="text-muted">Total Admissions</span>
                                                <h1 style="font-size: 35px" class="font-light"> {{count($item[2])}}</h1>
                                            </div>
                                            <div class="col-md-3 text-right">
                                                <span class="text-muted">Paid</span>
                                                <h1 style="font-size: 35px;color: #057205" > {{count($total_cr_proj)}}</h1>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.admission_spring')
    @include('components.admission_fall')
@endsection


@section('script')
{{--    <script>--}}

{{--        $( document ).ready(function() {--}}
{{--            $.ajaxSetup({--}}
{{--                headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }--}}
{{--            });--}}
{{--            jQuery.ajax({--}}
{{--                url:'{{route('tot_add_this_year')}}',--}}
{{--                type: 'GET',--}}
{{--                success: function( data ){--}}
{{--                    //tot_add_this_year--}}
{{--                    console.log(data);--}}
{{--                    $('#tot_add_month').text(data.tot_add_month)--}}
{{--                    $('#total_payed_cr').text(data.total_add_month_cr)--}}

{{--                },--}}
{{--                error: function (xhr, b, c) {--}}
{{--                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
@endsection
