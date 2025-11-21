<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Dental Hospital Treatment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Update Hospital Treatment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Create Hospital Treatment</li>

                </ol>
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

    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{url('dental_update_hospital_treatment')}}/{{$data->treatment_id}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TREATMENT ID </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{ $data->treatment_id   }}" name="treatment_id" id="treatment_id"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TREATMENT NAME </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name"  value="{{ $data->treatment_name }}" id="treatment_name' + "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FAST TRACK RATE </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="fast_track_rate" value="{{ $data->fast_track_rate }}" id="fast_track_rate' "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">EXECUTIVE RATE </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="executive_rate"  value="{{ $data->executive_rate }}"id="executive_rate' + "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">REGULAR RATE </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="regular_rate" value="{{ $data->regular_rate }}" id="regular_rate' + $grid_row + '"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                                <div class="form-group">
                                    <input type="submit" class="form-control" value="submit">
                                </div>

                        </div>

                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection



