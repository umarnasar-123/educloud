@extends('layout.main')
@section('title','Permissions Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Permissions Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('acl-permissions-list')}}">Permissions</a></li>
                    <li class="breadcrumb-item active">ACL Permissions Create</li>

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
                            <form class="form" method="POST" action="{{route('permission.store')}}">
                                @csrf

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-7">
                                            <label for="name">Name</label>
                                            <fieldset class="form-label-group
                                    form-group position-relative has-icon-left">
                                                <input type="text" class="form-control"
                                                       name="name"
                                                       id="name" placeholder="Name" required="">
                                                @if ($errors->has('name'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('name') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>
                                        <div class="col-3">
                                            <label for="name"><pre>By Marking this checkbox it will
create all permissions (list,edit,update,delete)
else only List will be created</pre>
                                            </label>
                                            <fieldset class="form-label-group
                                    form-group position-relative ">
                                                <input type="checkbox" class=""
                                                       name="make_all"
                                                       id="make_all">
                                                @if ($errors->has('make_all'))
                                                    <div class="aler alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('make_all') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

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
