
@extends('layouts/contentLayoutMaster')

@section('title', 'Details')

@section('content')

<!-- // Basic multiple Column Form section start -->
<section id="multiple-column-form">
  <div class="row match-height">
      <div class="col-12">
          <div class="card">
              <div class="card-header">
                  <h4 class="card-title">{{ucfirst($user->name)}}</h4>
              </div>
              <div class="card-content">
                  <div class="card-body">
                      <form class="form">
                          <div class="form-body">
                              <div class="row">
                                  <div class="col-md-6 col-12">
                                      <label>Name</label>
                                  </div>
                                  <div class="col-md-6 col-12">
                                    <label>Email</label> <bR>
                                  <span>{{$user->email}}</span>
                                  </div>
                                  <div class="col-md-6 col-12">
                                      <div class="form-label-group">
                                          <input type="text" id="city-column" class="form-control" placeholder="City" name="city-column">
                                          <label for="city-column">City</label>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-12">
                                      <div class="form-label-group">
                                          <input type="text" id="country-floating" class="form-control" name="country-floating" placeholder="Country">
                                          <label for="country-floating">Country</label>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-12">
                                      <div class="form-label-group">
                                          <input type="text" id="company-column" class="form-control" name="company-column" placeholder="Company">
                                          <label for="company-column">Company</label>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-12">
                                      <div class="form-label-group">
                                          <input type="email" id="email-id-column" class="form-control" name="email-id-column" placeholder="Email">
                                          <label for="email-id-column">Email</label>
                                      </div>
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
