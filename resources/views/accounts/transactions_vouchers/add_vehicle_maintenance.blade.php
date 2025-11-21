@extends('layout.main')
@section('title','Add Vehicle Maintenance')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Add Vehicle Maintenance</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('list-vehicles')}}">Vehicles List</a></li>

                    <li class="breadcrumb-item active">Add Vehicle Maintenance</li>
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
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('save-vehicle-maintenance') }}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Vehicle Reg No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="vehicle_reg_no" placeholder="Vehicle Reg No" aria-label="Vehicle Reg No" aria-describedby="basic-addon11" required maxlength="100">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Transaction Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="tdate" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Type</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="type" placeholder="Make" aria-label="Make" value="" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Maintenance Detail</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="mdetail" placeholder="Color" aria-label="Color" aria-describedby="basic-addon11" required maxlength="100">
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Vendor</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="vendor" placeholder="Chassis No" aria-label="Chassis No" value="" aria-describedby="basic-addon11" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Driver Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="driver" placeholder="Tax Paid Upto" aria-label="Tax Paid Upto" value="" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Amount</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="amount" placeholder="Km Driven" aria-label="Km Driven" value="" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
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

    <script>


    </script>
@endsection
