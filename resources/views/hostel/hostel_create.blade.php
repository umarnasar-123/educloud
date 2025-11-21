<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Hostel Create')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Hostel Create</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('/hostel/index')}}">Hostel</a></li>
                    <li class="breadcrumb-item">Hostel Create</li>
                </ol>
            </div>
        </div>
    </div>
    </div>
<br>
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
        <div class="col-md-12">
            <div class="card wizard-content">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Step wizard with validation</h4>
                    <h6 class="card-subtitle">You can us the validation like what we did</h6> -->
                    <form action="{{route('/hostel/store')}}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()
                        <h6>Create Hostel</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-2"></div>

                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="wlastName2"> Hostel Name  <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="hostel_name" >
                                        @if ($errors->has('hostel_name'))
                                            <div class="alert alert-danger" role="hostel_name">
                                                <h4 class="alert-heading"> {{ $errors->first('hostel_name') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div style="text-align: center;">

                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-2"></div>
                                <button style="color: white;" class="btn btn-primary" disabled type="submit">Submit</button>

                            </div>

                            <!-- ****************************************************************** -->
                        </section>
                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>
        const d = new Date();
        let text = d.toString();
        document.getElementById("date_text").innerHTML = text;


    </script>
@endsection
