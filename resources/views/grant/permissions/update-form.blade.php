@extends('layout.main')
@section('title','Permission Edit')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Permission Edit</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('acl-permissions-list')}}">Permissions</a></li>
                    <li class="breadcrumb-item active">ACL Permissions Edit</li>

                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
<!-- // Basic multiple Column Form section start -->
<section id="multiple-column-form">
  <div class="row match-height">
      <div class="col-12">
          <div class="card">

              <div class="card-content">
                  <div class="card-body">
                      <form class="form" method="POST" action="{{route('permissions.update',$Permission)}}">
                          @csrf
                          @method('PUT')

                    <div class="form-body">
                            <br>
                              <div class="row">
                                  <div class="col-12">
                                      <label for="name">Name</label>
                                    <fieldset class="form-label-group
                                    form-group position-relative has-icon-left">
                                      <input type="text" class="form-control"
                                      name="name" value="{{$Permission->name}}"
                                      id="name" placeholder="Name" required="">
                                      <div class="form-control-position">
                                          <i class="feather icon-map-pin"></i>
                                      </div>

                                      @if ($errors->has('name'))
                                      <div class="danger">
                                          {{ $errors->first('name') }}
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

@section('vendor-script')
{{-- vendor files --}}
@endsection
