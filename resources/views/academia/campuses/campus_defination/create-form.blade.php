@extends('layout.main')
@section('title','Permissions Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Projects / Campuses Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('campus.defination-list')}}">Projects / Campuses
                            List</a></li>
                    <li class="breadcrumb-item active">Projects / Campuses Create</li>

                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form" method="POST" action="{{route('campus.defination.store')}}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row offset-1">

                                        <div class="col-12 ">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control"
                                                   name="project"
                                                   id="project" placeholder="Name" >
                                            @if ($errors->has('project'))
                                                <div class="alert alert-danger">
                                                    <h4 class="alert-heading"> {{ $errors->first('project') }}</h4>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12  campus_create_form">
                                            <label for="name">Project Short Name</label>
                                                <input type="text" class="form-control"
                                                       name="project_short_name"
                                                       id="project_short_name" placeholder="Name" >
                                                @if ($errors->has('project_short_name'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('project_short_name') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12  campus_create_form">
                                            <label for="name">Project Short Code</label>
                                                <input type="text" class="form-control"
                                                       name="project_short_code"
                                                       id="project_short_code" placeholder="Name" >
                                                @if ($errors->has('project_short_code'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('project_short_code') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 campus_create_form">
                                            <label for="name">Address </label>
                                                <input type="textarea" class="form-control"
                                                       name="address"
                                                       id="address" placeholder="Name" >
                                                @if ($errors->has('address'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('address') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 campus_create_form">
                                            <label for="name">Phone No </label>

                                                <input type="text" class="form-control"
                                                       name="phone_no"
                                                       id="phone_no" placeholder="Name" >
                                                @if ($errors->has('phone_no'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('phone_no') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 campus_create_form">
                                            <label for="name">Fax No </label>
                                                <input type="text" class="form-control"
                                                       name="fax_no"
                                                       id="fax_no" placeholder="Name" >
                                                @if ($errors->has('fax_no'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('fax_no') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 campus_create_form">
                                            <label for="name">Web </label>
                                                <input type="text" class="form-control"
                                                       name="web"
                                                       id="web" placeholder="Name" >
                                                @if ($errors->has('web'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('web') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 campus_create_form">
                                            <label for="name">Email </label>
                                                <input type="text" class="form-control"
                                                       name="email"
                                                       id="email" placeholder="Name" >
                                                @if ($errors->has('email'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('email') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12">
                                            <input type="submit" class="btn btn-primary mr-1 mb-1" value="Submit">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Floating Label Form section end -->
@endsection

@section('script')

@endsection
