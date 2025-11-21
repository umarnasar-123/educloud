@extends('layout.main')
@section('title','HR Employee Hierarchy Edit Form')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR Employee Hierarchy Edit Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">HR Employee Hierarchy</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">HR Employee Hierarchy Edit Form</h4>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form method="post" action="{{route('hr-emp-hierarchy-update')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Employee Name : </label>
                                                <select class="select2 custom-select form-control required" id="dept" name="emp_id">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach( $all_emp_data as $emp )
                                                        <option value="{{$emp->emp_id}}" {{ ($emp->emp_id == $emp_hierarchy->emp_id) ? 'selected' : '' }}>{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Report To :</label>
                                                <select class="select2 custom-select form-control required" id="" name="level_id">
{{--                                                    <option value="">--- Choose ---</option>--}}
{{--                                                    @foreach( $all_emp_data as $emp )--}}
{{--                                                        <option value="{{$emp->emp_id}}" {{ ($emp->emp_id == $emp_hierarchy->level_id) ? 'selected' : '' }}>{{$emp->emp_name}} - {{$emp->emp_id}}</option>--}}
{{--                                                    @endforeach--}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Hierarchy Level : </label>
                                                <select class="select2 custom-select form-control required" id="" name="level_no">
                                                    <option value="">--- Choose ---</option>
{{--                                                    @foreach( $level as $le )--}}
{{--                                                    <option value="{{$le}}" {{ ($le == $emp_hierarchy->level_no) ? 'selected' : '' }}>{{$le}}</option>--}}
{{--                                                    @endforeach--}}
                                                </select>
                                            </div>
                                        </div>
                                    </div> <!-- Row -->
                                    <input type="hidden" name="id" value="{{request('id')}}">
                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                    <button type="submit" class="btn btn-dark">Cancel</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')


@endsection
