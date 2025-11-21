@extends('layout.main')
@section('title','Security Pass Create')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Security Pass Entry</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href=""> Security Pass List</a></li>
                    <li class="breadcrumb-item active">Security Pass Create</li>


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
        <div class="col-lg-12">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New Security Pass</h4>

                    <form class="form pt-3" method="post" action="{{route('security-pass-store')}}">
                        @CSRF
                        <div class="row">
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                </div>
                                                <input type="email" name="email" class="form-control" placeholder="Email">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('name') )
                                            <div class="text-danger">
                                                {{ $errors->first('name') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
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
                                <div class="row">
                                    <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Model</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div>
                                        <input type="text" name="model" placeholder="Model"  pattern="\d*" maxlength="13" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">

                                        {{--                                        <input type="text" name="cnic" pattern="[1-9]{1}[0-9]{9}" required class="form-control" placeholder="CNIC NO">--}}
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('model') )
                                    <div class="text-danger">
                                        {{ $errors->first('model') }}
                                    </div>
                                @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Type</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                                </div>
                                                <input type="text" name="type" placeholder="Type" maxlength="13" class="form-control">

                                                {{--                                        <input type="text" name="cnic" pattern="[1-9]{1}[0-9]{9}" required class="form-control" placeholder="CNIC NO">--}}
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('visit_of_purp') )
                                            <div class="text-danger">
                                                {{ $errors->first('visit_of_purp') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Chassis No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div><input type="text" name="chassis_no" placeholder="Chassis No"  class="form-control" >
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('chassis_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('chassis_no') }}
                                    </div>
                                @endif
{{--                                pattern="\d*" maxlength="13"--}}

                            </div>
                            <div class="col-md-4">
                                <div class="row">

                                    <div class="col-md-6">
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Student Card Expiry</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                                </div>
                                                <input type="date" name="expiry" placeholder="STD ID Expiry"  pattern="\d*" maxlength="13" class="form-control" >

                                                {{--                                        <input type="text" name="cnic" pattern="[1-9]{1}[0-9]{9}" required class="form-control" placeholder="CNIC NO">--}}
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('cnic') )
                                            <div class="text-danger">
                                                {{ $errors->first('cnic') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Security Pass No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-alarm-clock"></i></span>
                                        </div>
                                        <input type="text" name="pass_no" required class="form-control" placeholder="Security Pass No">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('time_in') )
                                    <div class="text-danger">
                                        {{ $errors->first('time_in') }}
                                    </div>
                                @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Previous Security No</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                                </div><input type="text" name="prev_secure_no" placeholder="Previous Security No"  pattern="\d*" maxlength="13" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('prev_secure_no') )
                                            <div class="text-danger">
                                                {{ $errors->first('prev_secure_no') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Vehicle No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div><input type="text" name="vehicle_no" placeholder="Vehicle No" maxlength="8" class="form-control">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('vehicle_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('vehicle_no') }}
                                    </div>
                                @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Engine No</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                                </div><input type="text" name="engine_no" placeholder="Engine No"  class="form-control" >
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('vehicle_no') )
                                            <div class="text-danger">
                                                {{ $errors->first('vehicle_no') }}
                                            </div>
                                        @endif
                                    </div>
{{--                                    pattern="\d*" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"--}}
                                </div>




                                <div class="form-group">
                                    <label class="control-label">Department Name</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="department_name">
                                            @foreach($dept as $key => $val)
                                                <option value="{{$val->department_name}}">{{$val->department_name}}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <small class="form-control-feedback"> Select Department Name </small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
                                <div class="form-group">
                                    <label>EMP ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-car"></i></span>
                                        </div>
                                        <input type="number" name="emp_id" minlength="4" maxlength="8" class="form-control" placeholder="Emp ID">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('vehicle_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('vehicle_no') }}
                                    </div>
                                @endif
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Employee Designation</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-car"></i></span>
                                                </div>
                                                <input type="text" name="emp_desig" class="form-control" placeholder="Employee Designation">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('emp_desig') )
                                            <div class="text-danger">
                                                {{ $errors->first('emp_desig') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                <div class="form-group">
                                    <label>Image</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-image"></i></span>
                                        </div>
                                        <input type="file" name="picture"   class="form-control" placeholder="Picture">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('nic_image') )
                                    <div class="text-danger">
                                        {{ $errors->first('nic_image') }}
                                    </div>
                                @endif
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Make</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div>
                                        <input type="text" name="make" placeholder="Make"   maxlength="13" class="form-control" >

                                        {{--                                        <input type="text" name="cnic" pattern="[1-9]{1}[0-9]{9}" required class="form-control" placeholder="CNIC NO">--}}
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('make') )
                                    <div class="text-danger">
                                        {{ $errors->first('make') }}
                                    </div>
                                @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Color</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                                </div><input type="text" name="color" placeholder="Color"  maxlength="13" class="form-control">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('color') )
                                            <div class="text-danger">
                                                {{ $errors->first('color') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Student CMS-Reg No.</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-credit-card"></i></span>
                                        </div><input type="text" name="std_cms_no" placeholder="Student CMS-Reg No."  pattern="\d*" maxlength="10" class="form-control">
                                        <span class="validity"></span>
                                    </div>
                                </div>
                                @if( $errors->first('std_cms_no') )
                                    <div class="text-danger">
                                        {{ $errors->first('std_cms_no') }}
                                    </div>
                                @endif
                            </div>

                        </div>






                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection
