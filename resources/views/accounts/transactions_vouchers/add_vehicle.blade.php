@extends('layout.main')
@section('title','Add Vehicle')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Add Vehicle</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('list-vehicles')}}">Vehicles List</a></li>

                    <li class="breadcrumb-item active">Add Vehicle</li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('save-vehicle') }}">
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
                                            <label>Model</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="model" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Make</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="make" placeholder="Make" aria-label="Make" value="" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Color</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="color" placeholder="Color" aria-label="Color" aria-describedby="basic-addon11" required maxlength="100">
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Chassis No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="chassis_no" placeholder="Chassis No" aria-label="Chassis No" value="" aria-describedby="basic-addon11" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Tax Paid Upto</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="tax_paid_upto" placeholder="Tax Paid Upto" aria-label="Tax Paid Upto" value="" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Km Driven</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="km_driven" placeholder="Km Driven" aria-label="Km Driven" value="" aria-describedby="basic-addon22" required>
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
