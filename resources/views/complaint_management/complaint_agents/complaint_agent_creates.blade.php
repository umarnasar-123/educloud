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
                    <li class="breadcrumb-item"><a href="#">  List</a></li>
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
                    <h4 class="card-title">Add New Agent</h4>
                    <form class="form pt-3" method="POST" id="std_id" action="{{route('complaint-agent-store')}}">
                        @csrf

                        <div class="form-group">
                            <label>Complaint Category</label>
                            <select class="custom-select form-control " required id="search-button" name="complaint_category_id">
                                <option value="">--- Choose ---</option>
                                @foreach($type as $kes => $types)
                                <option value="{{$types->complaint_type_id}}">{{$types->complaint_type}}</option>
                                @endforeach
                            </select>
                        </div>
                        @if( $errors->first('complaint_piriority') )
                            <div class="text-danger">
                                {{ $errors->first('complaint_for') }}
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="exampleInputEmail1">Select Complaint Type</label>
                            <select class="custom-select form-control " required  id="emp_id" name="emp_id">
                                <option value="0" disabled>Select Employee</option>
                                @foreach($employee as $item)
                                    <option value="{{$item->emp_id}}">{{$item->emp_name}} -- {{$item->emp_id}}</option>
                                @endforeach
                            </select>
                        </div>
                        @if( $errors->first('complaint_piriority') )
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

@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>




    </script>
@endsection
