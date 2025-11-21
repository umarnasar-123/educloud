<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Dental Hospital Treatment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Patient Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Create Patient Profile</li>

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

                    <form action="{{url('dental_update_patient_profile')}}/{{$data->patient_id}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT ID </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{$data->patient_id}}" name="patient_id" id="patient_id"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT NAME </label>

                                    <input type="text" style="min-width: 300px;" class="form-control"  value="{{$data->name}}" name="name" id="name"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">FATHER NAME </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="fname"  value="{{$data->fname}}" id="fname"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">OLG REG NO  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="old_no" value="{{$data->old_no}}"  id="old_no "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PATIENT CELL NO </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="cell_no" value="{{$data->cell_no}}"  id="cell_no"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PHONE NO  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="phone_no" value="{{$data->phone_no}}"  id="phone_no "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">GENDER  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="gender"  value="{{$data->gender}}" id="gender"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PLATIENT NIC </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="nic_no"  value="{{$data->nic_no}}" id="nic_no "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>



                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DATE OF BIRTH </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="dob"  value="{{$data->dob}}" id="dob "/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ADDRESS   </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="address" value="{{$data->address}}"  id="address"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DIAGNOSIS / REMARKS</label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="diagnosis"  value="{{$data->diagnosis}}" id="diagnosis"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DEPARTMENT  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="department_id" value="{{$data->department_id}}" id="department_id"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DOCTOR</label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="doctor_id" value="{{$data->doctor_id}}"  id="doctor_id"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">SHIFT</label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="shift" value="{{$data->shift}}"  id="shift"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TIME  </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="time"  value="{{$data->time}}" id="time"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">RATE TYPE </label>
                                    <input type="text" style="min-width: 300px;" class="form-control" name="rate_type"  value="{{$data->rate_type}}" id="rate_type"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                        </div>



                        <div class="form-group">
                            <input type="submit" class="form-control" value="submit">
                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>


@endsection



