<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Hostel Room Create')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Hostel Room Create</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('/hostelroom/index')}}">Hostel Rooms</a></li>
                    <li class="breadcrumb-item">Hostel Room Create</li>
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

        <div class="col-md-12">
            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <form action="{{ route('hostelroom.store') }}" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf
                        <h6>Create Hostel Room</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Select Hostel:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select form-control " id="hostel_id" name="hostel_id" required>
                                            <option value="">--- Choose ---</option>
                                            <option value="1">Boys Hostel</option>
                                            <option value="2">Girls Hostel</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('hostel_id'))
                                        <div class="alert alert-danger" role="hostel_id">
                                            <h4 class="alert-heading"> {{ $errors->first('hostel_id') }}</h4>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Room No  <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="room_no" required>
                                        @if ($errors->has('room_no'))
                                            <div class="alert alert-danger" role="room_no">
                                                <h4 class="alert-heading"> {{ $errors->first('room_no') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="wlastName2"> Capacity  <span class="danger">*</span> </label>
                                        <input type="text" class="form-control required" minlength="1"  maxlength="40" id="" name="capacity" required>
                                        @if ($errors->has('capacity'))
                                            <div class="alert alert-danger" role="capacity">
                                                <h4 class="alert-heading"> {{ $errors->first('capacity') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                <button class="btn btn-primary" type="submit" style="margin-top: 30px;">Submit</button>
                                </div>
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
