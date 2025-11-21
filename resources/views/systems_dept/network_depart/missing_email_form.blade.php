@extends('layout.main')
@section('title','Missing Email Update')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Missing Email Update</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('missing-email-list')}}">Missing Email List</a></li>
                    <li class="breadcrumb-item active">Update Email</li>


                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Missing Email Update</h4>

                    <form class="form pt-3" method="post" action="{{route('missing-email-form-post')}}">
                        @CSRF
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Emp ID</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                </div>

                                                <input type="text" name="emp_id" readonly value="{{$emp_data->emp_id}}" placeholder="Emp ID" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                                {{--                                        <input type="text" name="mobile"  pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}"  required class="form-control" placeholder="Mobile No">--}}
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('emp_id') )
                                            <div class="text-danger">
                                                {{ $errors->first('emp_id') }}
                                            </div>
                                        @endif


                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                </div>
                                                <input type="text" name="name" readonly value="{{$emp_data->emp_name}}"  required class="form-control" placeholder="Name">
                                                <span class="validity"></span>
                                            </div>
                                        </div>
                                        @if( $errors->first('name') )
                                            <div class="text-danger">
                                                {{ $errors->first('name') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                                </div>
                                                <input type="email"  name="email" class="form-control" placeholder="Email">
                                                <span class="validity"></span>
                                            </div>
                                            @if( $errors->first('email') )
                                                <div class="text-danger">
                                                    {{ $errors->first('email') }}
                                                </div>
                                            @endif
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
