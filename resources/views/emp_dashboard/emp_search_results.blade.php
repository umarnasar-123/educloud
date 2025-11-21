@extends('layout.main')
@section('title','Search Result')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Search Results</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Leaves Listing</li>
                </ol>
                <a href="{{ route('create-employee') }}" class="btn btn-success d-none d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Employee</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body" style="background: #ffdfd6;">
                    <h4 class="card-title">Search Employee</h4>

                    <form id="searchEmpForm" class="mt-4" method="post" action="{{route('search-emp')}}">
                        @csrf
                        <div class="form-group">
                            {{--                            <label for="exampleInputEmail1">Employee ID</label>--}}
                            <input type="text" class="form-control" id="search" name="search" placeholder="Employee ID or Name" required>
                            <small id="emailHelp" class="form-text text-muted">Search Employee by name or by ID</small>
                            <div id="searchError" class="alert-danger"></div>
                        </div>
                        <button id="searchBtn" type="button" class="btn btn-dark">Search</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <div class="row el-element-overlay">

            <!-- User Card -->
            @foreach( $search_records as $sr )
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="el-card-item">
                        <div class="el-card-avatar el-overlay-1">
                            <img @if(file_exists( public_path('hr_emp_official_image/'.$sr->emp_id.'.jpg') )) src="{{asset('hr_emp_official_image/'.$sr->emp_id.'.jpg')}}" @else src="{{asset('hr_emp_official_image/avatar.png')}}" @endif alt="user">
                            <div class="el-overlay scrl-dwn">
                                <ul class="el-info">
                                    <li>
                                        <a class="btn default btn-outline image-popup-vertical-fit" @if(file_exists( public_path('hr_emp_official_image/'.$sr->emp_id.'.jpg') )) href="{{asset('hr_emp_official_image/'.$sr->emp_id.'.jpg')}} @else href="{{asset('hr_emp_official_image/avatar.png')}} @endif">
                                            <i class="icon-magnifier"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="btn default btn-outline" href="{{url('/edit/employee/'.$sr->emp_id)}}">
                                            <i class="icon-link"></i>
                                        </a>
                                    </li>
                                    <li>

                                        @if(file_exists( public_path('hr_emp_official_image/'.$sr->emp_id.'.jpg') ))
                                        <a class="btn default btn-outline" href="{{url('/print/employee/report/'.$sr->emp_id)}}">
                                            <i class="fas fa-address-card"></i>
                                        </a>
                                        @else
                                            <h1 style="color: red;font-size: 20px;" >Image not found Please insert image! </h1>
                                        @endif

                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="el-card-content">
                            <h4 class="box-title">{{$sr->emp_name}} - <var>({{$sr->emp_id}})</var> </h4>
                            <small>{{$sr->designation}}</small>
                            <br>
                            @if($sr->emp_status == 'Active')
                                <div class=" label label-table label-success">{{$sr->emp_status}}</div>
                            @else
                                <div class=" label label-table label-danger">{{$sr->emp_status}}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- User Card -->

        </div>

    </div>


@endsection


@section('script')
    <!-- Magnific popup JavaScript -->
    <script src="{{ asset('public/assets/node_modules/Magnific-Popup-master/dist/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{ asset('public/assets/node_modules/Magnific-Popup-master/dist/jquery.magnific-popup-init.js')}}"></script>

    <script>
    $("#searchBtn").click(function (){
        var searchInput = $("#search").val();

        if( searchInput.length > 2 ){
            $("#searchEmpForm").submit();
        } else {
            $("#searchError").html('Type minimum 3 characters.');
        }
    });
    </script>

@endsection
