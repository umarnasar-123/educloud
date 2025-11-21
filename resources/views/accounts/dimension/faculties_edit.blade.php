@extends('layout.finance_main')
@section('title','Edit Faculty')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Faculty</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('list-faculty')}}">Faculty List</a></li>
                    <li class="breadcrumb-item active">Edit Faculty</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Edit Faculty</h4>

                    <form class="form pt-3" method="POST" action="{{route('edit-faculties-post')}}">
                        @CSRF
                        <div class="form-group">
                            <label>New Faculty ID</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_id" value="{{$edit_data->faculty_id}}" readonly required class="form-control" placeholder="New Blood Group ID" >
                            </div>
                        </div>
                        @if( $errors->first('faculty_id') )
                            <div class="text-danger">
                                {{ $errors->first('faculty_id') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>New Faculty Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_name" value="{{$edit_data->faculty}}" minlength="1" maxlength="50" required class="form-control" placeholder="New Faculty Name">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('faculty_name') )
                            <div class="text-danger">
                                {{ $errors->first('faculty_name') }}
                            </div>
                        @endif

                        <div class="form-group">
                            <label>New Faculty Short Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_short_name" value="{{$edit_data->faculty_short_name}}" style='text-transform:uppercase' minlength="1" maxlength="10"  class="form-control" placeholder="New Faculty Short Name">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('faculty_short_name') )
                            <div class="text-danger">
                                {{ $errors->first('faculty_short_name') }}
                            </div>
                        @endif


                        <div class="form-group">
                            <label>Company Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_code"  value="{{$edit_data->company_code}}" class="form-control" placeholder="">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('acc_code') )
                            <div class="text-danger">
                                {{ $errors->first('acc_code') }}
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_name" value="{{$edit_data->company_code}}" class="form-control" placeholder="">
                                <span class="validity"></span>
                            </div>
                        </div>
                    <div class="row">
                        <div class="col-md-6">
                                <div class="form-group has-success">
                                    <label class="control-label">Status</label>
                                        <select class="form-control custom-select" name="enable_flag">
                                            <option value="">Select option</option>
                                        <option value="Y" {{$edit_data->enable_flag=='Y'?'Selected':''}}>Y</option>
                                        <option value="N" {{$edit_data->enable_flag=='N'?'Selected':''}}>N</option>
                                        </select>
                                    <small class="form-control-feedback"> Select Status </small>
                                </div>
                        </div>

                    <div class="col-md-6">
                    <div class="form-group has-success">
                    <label class="control-label">Academic Status</label>
                    <select class="form-control custom-select" name="academic_flag">
                    <option value="Y">Y</option>
                    <option value="N">N</option>
                    </select>
                    <small class="form-control-feedback"> Select Academic Status </small> </div>
                    </div>

                    </div>

                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

