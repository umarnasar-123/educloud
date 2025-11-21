@extends('layout.main')
@section('title','Faculties Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Faculties Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('faculities-list')}}">Faculties
                            List</a></li>
                    <li class="breadcrumb-item active">Faculties Create</li>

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
                            <form class="form" method="POST" action="{{route('faculties.store')}}">
                                @csrf

                                <div class="form-body">
                                    <div class="row offset-1">

                                        <div class="col-12 required">
                                            <label for="name" class="required">Faculty Name</label>
                                            <input type="text" class="form-control"
                                                   name="faculty"
                                                   id="faculty" placeholder="Faculty" >
                                            @if ($errors->has('faculty'))
                                                <div class="alert alert-danger">
                                                    <h4 class="alert-heading"> {{ $errors->first('faculty') }}</h4>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Faculty Short Name" class="required">Faculty Short Name</label>
                                                <input type="text" class="form-control"
                                                       name="faculty_short_name"
                                                       id="project_short_name" placeholder="Name" >
                                                @if ($errors->has('faculty_short_name'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('faculty_short_name') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Faculty Short Code">Faculty Short Code</label>
                                                <input type="text" class="form-control"
                                                       name="faculty_short_code"
                                                       id="faculty_short_code" placeholder="Name" >
                                                @if ($errors->has('faculty_short_code'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('faculty_short_code') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12 mt-3">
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
