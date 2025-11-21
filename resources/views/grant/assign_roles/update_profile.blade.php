
@extends('layouts/contentLayoutMaster')

@section('title', 'Update Password')

@section('content')

<!-- // Basic multiple Column Form section start -->
<section id="multiple-column-form">
  <div class="row match-height">
      <div class="col-12">
          <div class="card">

              <div class="card-content">
                  <div class="card-body">
                  <form class="form" method="POST" action="{{url('updateprofile')}}/{{$user->id}}" enctype="multipart/form-data">
                
                    @csrf

                    <div class="form-body">
                            <br>
                              <div class="row">
                              <div class="col-md-4 mb-2">
                                        <fieldset class="form-label-group form-group position-relative has-icon-left">
                                            <label for="name">Name  <i data-feather="user"></i></label>
                                            <input type="text" class="form-control" name="name" id="name" value="{{$user->name}}">
                                          <div class="form-control-position">
                                          </div>
                                          @if ($errors->has('name'))
                                                <div class="alert alert-danger" role="name">
                                                    <h4 class="alert-heading">{{ $errors->first('name') }}</h4>
                                                </div>
                                          @endif
                                        </fieldset>

                                      </div>
                                      <div class="col-md-4 mb-2">
                                        <fieldset class="form-label-group form-group position-relative has-icon-left">
                                            <label for="name">Image  <i data-feather="user"></i></label>
                                            <input type="file" class="form-control" name="image" id="image" >
                                          <div class="form-control-position">
                                          </div>
                                          
                                        </fieldset>

                                      </div>
                              <div class="col-md-4 mb-2">
                                        <fieldset class="form-label-group form-group position-relative has-icon-left">
                                            <label for="password">New Password <i data-feather='lock'></i></label>
                                            <input type="password" class="form-control" name="password" id="password" placeholder="Password" >
                                          <div class="form-control-position">
                                          </div>
                                          @if ($errors->has('password'))
                                          <div class="danger">
                                              {{ $errors->first('password') }}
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
    <script src="{{ asset(mix('vendors/js/forms/select/select2.full.min.js')) }}"></script>
    <script src="{{ asset(mix('/js/scripts/forms/form-select2.js')) }}"></script>
{{-- vendor files --}}
@endsection
