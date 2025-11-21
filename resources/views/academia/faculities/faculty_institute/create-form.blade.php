@extends('layout.main')
@section('title','Faculties Institutes Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Faculties Institutes Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('institute-list')}}">Faculties
                            List</a></li>
                    <li class="breadcrumb-item active">Faculties Institutes Create</li>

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
                            <form class="form" method="POST" action="{{route('institute.store')}}">
                                @csrf

                                <div class="form-body">
                                    <div class="row offset-1">

                                        <div class="col-12 required">
                                            <label for="Institute name" class="required">Institute Name</label>
                                            <input type="text" class="form-control"
                                                   name="institute_name"
                                                   id="institute_name" placeholder="Institute" required>
                                            @if ($errors->has('institute_name'))
                                                <div class="alert alert-danger">
                                                    <h4 class="alert-heading"> {{ $errors->first('institute_name') }}</h4>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Institute Short Name" class="required">Institute Short Name</label>
                                                <input type="text" class="form-control"
                                                       name="institute_short_name"
                                                       id="institute_short_name" placeholder="Institute" required>
                                                @if ($errors->has('institute_short_name'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('institute_short_name') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Institute Short Code">Institute Short Code</label>
                                                <input type="text" class="form-control"
                                                       name="institute_short_code"
                                                       id="institute_short_code" placeholder="Institute Short Code" required>
                                                @if ($errors->has('institute_short_code'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('institute_short_code') }}</h4>
                                                    </div>
                                                @endif
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="name">Faculty</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="faculty_id"
                                                        id="faculty_id" style="width: 100% auto;" required>
                                                    <option value="">Select Faculity</option>
                                                    @foreach($faculties as $key => $faculty)
                                                        <option
                                                            value="{{$faculty->faculty_id}}">{{$faculty->faculty}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('faculty_id'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('faculty_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>
                                        </div>

                                        <div class="col-12  create_form">
                                            <label for="name">Enable Flag</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="enable_flag"
                                                        id="enable_flag" style="width: 100% auto;" required>
                                                    <option value="">Select Flag</option>
                                                    <option value="Y">YES</option>
                                                    <option value="N">NO</option>
                                                </select>
                                                @if ($errors->has('institute_id'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('institute_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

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
