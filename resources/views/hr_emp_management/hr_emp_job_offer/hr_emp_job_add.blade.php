@extends('layout.main')
@section('title','HR Add New Job Offer')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Add New Job Offer</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('hr-dashboard')}}">HR Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('hr-emp-management-title-list')}}">HR Job Offer List</a></li>
                    <li class="breadcrumb-item active">HR Add New Job Offer</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Sample Form with the Icons</h4>
                    <form class="form pt-3">
                        <div class="row">
                            <div class="col-md-12">
                        <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-3">

                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Job Letter ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" name="job_letter_id" minlength="1" maxlength="50" class="form-control-lg" placeholder="Job Letter ID">
                                        </div>
                                    </div>

                                </div>

                            </div>





                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon4"><i class="ti-lock"></i></span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Confirm Password" aria-label="Password" aria-describedby="basic-addon4">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                        <button type="submit" class="btn btn-dark">Cancel</button>
                    </form>
                </div>

            </div>
        </div>


    </div>

@endsection

