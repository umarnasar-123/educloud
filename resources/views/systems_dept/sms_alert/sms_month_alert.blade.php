@extends('layout.main')
@section('title','HU SMS Alert For Month')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HU SMS Alert For Month</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HU SMS Alert For Month</li>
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
                    <h4 class="card-title">HU SMS Alert For Month</h4>
                    <form class="form" method="POST" action="{{route('sms-alert-for-month-post')}}">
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
                            <label>Choose Date Range:</label>
                            <div class='input-group mb-3'>
                                <input type="date" class="form-control" required name="fDate" >
                                <input type="date" class="form-control" required name="tDate" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Project:</label>
                            <div class='input-group mb-3'>
                                <select id="project" name="project" class="form-control" required>
                                    <option value="">Choose Project</option>
                                    @foreach( $projects as $p )
                                    <option value="{{$p->project_id}}">{{$p->project}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Faculty:</label>
                            <div class='input-group mb-3'>
                                <select id="faculty" name="faculty" class="form-control" required>
                                    <option value="">Choose Faculty</option>
                                    @foreach( $faculty as $f )
                                        <option value="{{$f->faculty_id}}">{{$f->faculty}}</option>
                                    @endforeach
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
