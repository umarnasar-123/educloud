@extends('layout.main')
@section('title','Update Role')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Role Edit</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('acl-role-list')}}">Role</a></li>
                    <li class="breadcrumb-item active">ACL Role List</li>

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
                            <form class="form" method="POST" action="{{route('role.update',$roles)}}">
                                @csrf
                                @method('PUT')

                                <div class="form-body">
                                    <br>
                                    <div class="row">
                                        <div class="col-12">

                                            <fieldset class="form-label-group
                                    form-group position-relative has-icon-left">

                                                <input type="text" class="form-control"
                                                       name="name"
                                                       value="{{$roles->name}}"
                                                       id="name" placeholder="Name" required="">
                                                <div class="form-control-position">
                                                    <i class="feather icon-user"></i>
                                                </div>
                                                <label for="name">Name</label>
                                                @if ($errors->has('name'))
                                                    <div class="danger">
                                                        {{ $errors->first('name') }}
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>
                                        <div class="col-12">


                                            @if ($errors->has('roles'))
                                                <div class="alert alert-danger alert-block">
                                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                                    {{ $errors->first('roles') }}
                                                </div>
                                            @endif

                                            <div class='form-group'>
                                                <h2>Permissions</h2>


                                            </div>
                                            <div class="row">
                                                @foreach ($Permissions as $permission)
                                                    <div class="col-md-3">

                                                        <div class="col">
                                                            <div class="vs-checkbox-con vs-checkbox-primary">
                                                                <input type="checkbox"
                                                                       {{
                                    in_array($permission->id,$roles_permissions) ? 'checked' : ''
                                }}
                                                                       name="permissions[]" value={{$permission->id}}>
                                                                <span class="vs-checkbox">
                                              <span class="vs-checkbox--check">
                                                <i class="vs-icon feather icon-check"></i>
                                              </span>
                                            </span>
                                                                <span class="">{{ucfirst($permission->name)}}</span>
                                                            </div>
                                                        </div>

                                                        {{-- {{ Form::checkbox('roles[]',   ) }}
                                                        {{ Form::label($role->name, ucfirst($role->name)) }} --}}
                                                        <hr>
                                                    </div>
                                                @endforeach


                                            </div>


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
@section('page-script')
    {{-- Page js files --}}

@endsection

