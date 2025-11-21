@extends('layout.finance_main')
@section('title','Edit Faculty/Functional Area')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Faculty/Functional Area</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('list-faculty')}}">Faculty/Functional Area List</a></li>
                    <li class="breadcrumb-item active">Edit Faculty/Functional Area</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Edit Faculty/Functional Area</h4>

                    <form class="form pt-3" method="POST" action="{{route('edit-faculty-post')}}">
                        @CSRF
                        <input type="hidden" value="{{request('id')}}" name="id">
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
                            <label>Faculty/Functional Area Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_code"  required class="form-control" placeholder="Faculty Code" value="{{$edit_data->faculty_code}}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Faculty/Functional Area Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_name" required class="form-control" placeholder="Faculty Name" value="{{$edit_data->faculty_name}}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Old Faculty Code/Name</label>
                            <select class="custom-select form-control select2" name="old_faculty_id1">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id1==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                            
                            
                        </div> 

                        <div class="form-group">
                            <label>Old Faculty Code/Name 2</label>
                            <select class="custom-select form-control select2" name="old_faculty_id2">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id2==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Old Faculty Code/Name 3</label>
                            <select class="custom-select form-control select2" name="old_faculty_id3">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id3==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Old Faculty Code/Name 4</label>
                            <select class="custom-select form-control select2" name="old_faculty_id4">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id4==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Old Faculty Code/Name 5</label>
                            <select class="custom-select form-control select2" name="old_faculty_id5">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id5==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Old Faculty Code/Name 6</label>
                            <select class="custom-select form-control select2" name="old_faculty_id6">
                                <option value="">--- Choose ---</option>
                                @foreach($old_faculty as $key => $val)
                                    <option value="{{$val->faculty_id}}" {{($edit_data->old_faculty_id6==$val->faculty_id) ? 'selected' : '' }}>{{$val->faculty}}--{{$val->faculty_id}}</option>
                                @endforeach

                            </select>
                        </div>

                        <button type="submit" class="btn btn-success mr-2">Update</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

