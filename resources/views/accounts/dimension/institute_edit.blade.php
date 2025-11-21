@extends('layout.finance_main')
@section('title','Edit Institute')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Institute</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('institutes')}}">Institute List</a></li>
                    <li class="breadcrumb-item active">Edit Institute</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Edit Institute</h4>

                    <form class="form pt-3" method="POST" action="{{route('edit-institute-post')}}">
                        @CSRF
                        <div class="form-group">
                            <label>Company Code</label>
                            <select class="custom-select form-control " id="comp_code" required name="company_code">
                                <option value="">--- Choose ---</option>
                                @foreach($company_code as $key => $val)
                                    <option value="{{$val->company_code}}"  {{($edit_data->company_code==$val->company_code) ? 'selected' : '' }}>{{$val->company_code}}</option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_name" id="c_name"  required class="form-control" placeholder="Company Name" value="{{$edit_data->company_name}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Operating Unit Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="project_code" id="project_code"  required class="form-control" placeholder="Project Code" value="{{$edit_data->project_code}}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Operating Unit Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="project_name" id="project_name" required class="form-control" placeholder="Project Name" value="{{$edit_data->project_name}}">

                            </div>
                        </div>


                        <div class="form-group">
                            <label>Faculty Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_code"  required class="form-control" placeholder="Faculty Code" value="{{$edit_data->faculty_code}}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Faculty Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_name" required class="form-control" placeholder="Faculty Name" value="{{$edit_data->faculty_name}}">

                            </div>
                        </div>


                        <div class="form-group">
                            <label>Institute Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="institute_code"  required class="form-control" placeholder="Institute Code" value="{{$edit_data->institute_code}}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institute Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="institute_name" required class="form-control" placeholder="Institute Name" value="{{$edit_data->institute_name}}">

                            </div>
                        </div>


                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

