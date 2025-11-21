@extends('layout.main')
@section('title','Departments Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Department Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('departments-list')}}">Department
                            List</a></li>
                    <li class="breadcrumb-item active">Departments Create</li>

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
                            <form class="form" method="POST" action="{{route('departments.store')}}">
                                @csrf

                                <div class="form-body">
                                    <div class="row offset-1">

                                        <div class="col-12 required">
                                            <label for="name" class="required">Dept Name</label>
                                            <fieldset>
                                            <input type="text" class="form-control"
                                                   name="department"
                                                   id="department" placeholder="Department Name" required>
                                            @if ($errors->has('department'))
                                                <div class="alert alert-danger">
                                                    <h4 class="alert-heading"> {{ $errors->first('department') }}</h4>
                                                </div>
                                            @endif
                                             </fieldset>
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Faculty Short Name" class="required">Dept Short Name</label>
                                            <fieldset>
                                                <input type="text" class="form-control"
                                                       name="department_short_name"
                                                       id="department_short_name" placeholder="Dept Short Name" required>
                                                @if ($errors->has('department_short_name'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('department_short_name') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>
                                        </div>

                                        <div class="col-12  create_form mt-3">
                                            <label for="Faculty Short Code">Dept Short Code</label>
                                            <fieldset>
                                                <input type="text" class="form-control"
                                                       name="department_short_code"
                                                       id="department_short_code" placeholder="Dept Short Code" required>
                                                @if ($errors->has('department_short_code'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('department_short_code') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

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
                                            <label for="name">Institute</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="institute_id"
                                                        id="institute_id" style="width: 100% auto;" required>
                                                    <option value="">Select Institute</option>
                                                </select>
                                                @if ($errors->has('institute_id'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('institute_id') }}</h4>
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


                                        <div class="col-12  create_form">
                                            <label for="name">OBE Type</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="obe_type"
                                                        id="enable_flag" style="width: 100% auto;" required>
                                                    <option value="">Select OBE Type</option>
                                                    <option value="SYDNEY">SYDNEY</option>
                                                    <option value="WASHINGTON">WASHINGTON</option>
                                                    <option value="SEOUL">SEOUL</option>
                                                </select>
                                                @if ($errors->has('obe_type'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('obe_type') }}</h4>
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
    <script>
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).on('change', '#faculty_id', function () {

            var faculty_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: '/acl/faculty/getInstitute',
                data: {_token: CSRF_TOKEN, faculty_id: faculty_id},
                success: function (data) {
                    $("#institute_id").html(data.html);
                }
            });

        });
    </script>
@endsection
