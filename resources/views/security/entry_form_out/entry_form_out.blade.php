@extends('layout.main')
@section('title','GatePass Entry Form Out')
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">GatePass Entry Form Out</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('gate-entry-list')}}"> Gate Entries List</a></li>
                    <li class="breadcrumb-item active">GatePass Entry Out</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">HR Add New Designations</h4>
                    <h5 class="card-subtitle">made with bootstrap elements</h5>
                    <form class="form pt-3" method="POST" action="{{route('gate-entry-create-post')}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Name</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" name="name" minlength="5" maxlength="30" required class="form-control" placeholder="Name">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('name') )
                                    <div class="text-danger">
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label>Mobile No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="no" name="mobile" minlength="11" maxlength="11" required class="form-control" placeholder="Mobile No">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('mobile') )
                                    <div class="text-danger">
                                        {{ $errors->first('mobile') }}
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label>Department Name</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-home"></i></span>
                                        </div>
                                        <input type="text" name="department_name" minlength="5" maxlength="30" required class="form-control" placeholder="department_name">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('department_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('department_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>CNIC No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div>
                                        <input type="number" name="cnic" minlength="13" maxlength="13" required class="form-control" placeholder="CNIC NO">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('cnic') )
                                    <div class="text-danger">
                                        {{ $errors->first('cnic') }}
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label>Time In</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-alarm-clock"></i></span>
                                        </div>
                                        <input type="time" name="time_in" minlength="5" maxlength="30" required class="form-control" placeholder="Time In">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('time_in') )
                                    <div class="text-danger">
                                        {{ $errors->first('time_in') }}
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label>Visit of Purpose</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            {{--                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>--}}
                                        </div>
                                        <textarea rows="4" cols="50" name="comment" required class="form-control">Visit of Purpose</textarea>
                                        {{--                                        <span class="validity"></span>--}}
                                    </div>
                                </div>
                                @if( $errors->first('visit_of_purp') )
                                    <div class="text-danger">
                                        {{ $errors->first('visit_of_purp') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Vehicle No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-car"></i></span>
                                        </div>
                                        <input type="text" name="vehicle_no" minlength="6" maxlength="8" required class="form-control" placeholder="Vehicle No">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('vehicle_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('vehicle_no') }}
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label>Time Out</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-alarm-clock"></i></span>
                                        </div>
                                        <input type="time" name="time_out" minlength="5" maxlength="30" required class="form-control" placeholder="Time Out">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('time_out') )
                                    <div class="text-danger">
                                        {{ $errors->first('time_out') }}
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>CNIC Image</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-image"></i></span>
                                                </div>
                                                <input type="file" name="nic_image"   class="form-control" placeholder="CNIC Image">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('designation_type') )
                                            <div class="text-danger">
                                                {{ $errors->first('designation_type') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Vehicle Image</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-image"></i></span>
                                                </div>
                                                <input type="file" name="vehicle_image" class="form-control" placeholder="CNIC Image">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('designation_type') )
                                            <div class="text-danger">
                                                {{ $errors->first('designation_type') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>






                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection
