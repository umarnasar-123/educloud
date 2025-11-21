@extends('layout.main')
@section('title','GatePass Entry Form In Create')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add New GatePass Entry</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('gate-entry-list')}}"> Gate Entries List</a></li>
                    <li class="breadcrumb-item active">GatePass Entry Create</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New GatePass Entry</h4>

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

                                        <input type="text" name="mobile" pattern="\d*" maxlength="11" placeholder="Mobile No accept only 11 digit" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
{{--                                        <input type="text" name="mobile"  pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}"  required class="form-control" placeholder="Mobile No">--}}
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('mobile') )
                                    <div class="text-danger">
                                        {{ $errors->first('mobile') }}
                                    </div>
                                @endif



                                    <div class="form-group has-success">
                                        <label class="control-label">Department Name</label>
                                        <select class="form-control custom-select select2" name="department_name">
                                            @foreach($dept as $key => $val)
                                            <option value="{{$val->department_short_name}}">{{$val->department_name}}</option>
                                            @endforeach
                                        </select>
                                        <small class="form-control-feedback"> Select Department Name </small>
                                    </div>



{{--                                <div class="form-group">--}}
{{--                                    <label>Department Name</label>--}}
{{--                                    <div class="input-group mb-3">--}}
{{--                                        <div class="input-group-prepend">--}}
{{--                                            <span class="input-group-text" id="basic-addon11"><i class="ti-home"></i></span>--}}
{{--                                        </div>--}}
{{--                                        <input type="text" name="department_name"  required class="form-control" placeholder="department_name">--}}
{{--                                        <span class="validity"></span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if( $errors->first('department_name') )--}}
{{--                                    <div class="text-danger">--}}
{{--                                        {{ $errors->first('department_name') }}--}}
{{--                                    </div>--}}
{{--                                @endif--}}
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>CNIC No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div>
                                        <input type="text" name="cnic" placeholder="CNIC No accept only 13 digit"  pattern="\d*" maxlength="13" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">

{{--                                        <input type="text" name="cnic" pattern="[1-9]{1}[0-9]{9}" required class="form-control" placeholder="CNIC NO">--}}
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
                                        <input type="datetime-local" name="time_in"  required class="form-control" placeholder="Time In">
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
                                        <textarea placeholder="Visit of purpose write here..."  rows="4" cols="50" minlength="0" maxlength="150" name="comment" required class="form-control"></textarea>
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
                                @if( $errors->first('nic_image') )
                                    <div class="text-danger">
                                        {{ $errors->first('nic_image') }}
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
                                                <input type="file" name="vehicle_image" class="form-control" placeholder="Vehicle Image">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('vehicle_image') )
                                            <div class="text-danger">
                                                {{ $errors->first('vehicle_image') }}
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
