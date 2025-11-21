@extends('layout.main')
@section('title','HR All Leaves')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR All Leaves</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HR All Leaves</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">

        <div class="card-body p-b-0">
            <h4 class="card-title">HR All Leaves</h4>
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">
                    <div class="p-20">

                        <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('all-leaves') }}">
                            @CSRF
                            <div class="row">

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Emp ID</label>
                                        <select id="emp_id" name="emp_id" class="form-control custom-select select2">
                                            <option value="">Choose an Employee</option>
                                            @foreach( $emp as $row )
                                                <option value="{{$row->emp_id}}">{{ $row->emp_name }} - ({{$row->project_short_name}}) - ({{$row->emp_id}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Start Date</label>
                                        <input type="date" class="form-control" name="sdate" aria-describedby="basic-addon11">
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">End Date</label>
                                        <input type="date" class="form-control" name="edate" aria-describedby="basic-addon11">
                                    </div>
                                </div>

                            </div> <!-- Row -->

                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>



@endsection
@section('script')


@endsection
