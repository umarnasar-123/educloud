@extends('layout.main')
@section('title','HU SMS Alert')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HU SMS Alert</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HU SMS Alert</li>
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
                    <h4 class="card-title">HU SMS Alert</h4>
                    <form class="form" method="POST" action="{{route('sms-alert-post')}}">
                        @CSRF
                        <div class="col-md-6">
                            <label>Choose Employee's Status:</label>
                            <div class='input-group mb-3'>
                                <select id="emp" name="emp_status" class="form-control" required>
{{--                                    <option value="">Choose Employee's Status</option>--}}
                                    <option value="Active">Active</option>

                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Choose Attendance Status:</label>
                            <div class='input-group mb-3'>
                                <select id="emp" name="att_status" class="form-control" required>
                                    <option value="">Choose Attendance Status</option>
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>

                                </select>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


@endsection
