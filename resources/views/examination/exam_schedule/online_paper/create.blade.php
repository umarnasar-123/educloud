<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Add New Transport')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> Add New Transport</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('transport_list')}}">Transport List</a></li>
                        <li class="breadcrumb-item active"> Add New Transport</li>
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


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('store-new-schedule')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">Project/Campus</label>
                                    <select class="custom-select form-control" onchange="getDept();" name="project_id" id="project_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach($project as $key => $faculties)
                                            <option value="{{$faculties->project_id}}">{{$faculties->project}}</option>
                                        @endforeach


                                    </select>

                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Faculty</label>
                                    <select class="custom-select form-control" onchange="getDept();" name="faculty_id" id="faculty_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach($faculty as $key => $faculties)
                                            <option value="{{$faculties->faculty_id}}">{{$faculties->faculty}}</option>
                                        @endforeach


                                    </select>
                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">Offer Type</label>
                                    <select class="custom-select form-control" onchange="getDept();" name="offer_type" id="offer_type">

                                        <option value="">--- Choose ---</option>
                                        @foreach($offer_type as $key => $faculties)
                                            <option value="{{$faculties->a}}">{{$faculties->a}}</option>
                                        @endforeach


                                    </select>

                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">Activity</label>
                                    <select class="custom-select form-control" onchange="getDept();" name="activity_id" id="activity_id">
                                        <option value=""></option>
                                        <option value="Final Exam">Final Exam</option>
                                        <option value="Midterm Exam">Midterm Exam</option>
                                        <option value="Annual">Annual</option>
                                        <option value="2nd Annual">2nd Annual</option>
                                    </select>

                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">Submission Start From Date</label>
                                    <input type="date" class="form-control"    name="from_date" id="from_date"  value="">

                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label id="active_std1">Submission Due Date</label>
                                    <input type="date" class="form-control"    name="due_date" id="due_date"  value="">

                                </div>

                            </div>

                            <div class="form-group">
                                <br>
                                <input type="submit" style="margin-top: 9px;background-color: #fb9678;color: white;" class="form-control" value="submit">
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection
@section('script')
    <script>
    </script>
@endsection

