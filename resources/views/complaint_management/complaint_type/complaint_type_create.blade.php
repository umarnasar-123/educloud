@extends('layout.main')
@section('title','Add New Complaint Type')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add New Complaint Type</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('complaint-type')}}">Complaint Type List</a></li>
                    <li class="breadcrumb-item active">Add New Complaint Type</li>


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
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New Complaint Type</h4>
                    <form class="form pt-3" method="POST" action="{{route('complaint-store')}}">
                        @CSRF
                        <div class="form-group">
                            <label>New Complaint Type ID</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="comp_type_id" value="{{$tesla}}" readonly required class="form-control" placeholder="New Blood Group ID" >
                            </div>
                        </div>
                        @if( $errors->first('comp_type_id') )
                            <div class="text-danger">
                                {{ $errors->first('comp_type_id') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>New Complaint Type Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="comp_type_name"  minlength="1" maxlength="50" required class="form-control" placeholder="New Complaint Type Name">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('comp_type_name') )
                            <div class="text-danger">
                                {{ $errors->first('comp_type_name') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>New Complaint Category</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="cmplnt_ctgry"  minlength="1" maxlength="50" required class="form-control" placeholder="New Complaint Category">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('cmplnt_ctgry') )
                            <div class="text-danger">
                                {{ $errors->first('cmplnt_ctgry') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>New Complaint For</label>
                            <select class="custom-select form-control " required id="" name="complaint_for">
                                <option value="">--- Choose ---</option>
                                <option value="All">All</option>
                                <option value="Student">Student</option>
                                <option value="Employee">Employee</option>
                            </select>
                        </div>
                        @if( $errors->first('complaint_for') )
                            <div class="text-danger">
                                {{ $errors->first('complaint_for') }}
                            </div>
                        @endif
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

