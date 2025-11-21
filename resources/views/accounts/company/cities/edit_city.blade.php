@extends('layout.finance_main')
@section('title','Edit City')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit City</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('city-list')}}">City List</a></li>

                    <li class="breadcrumb-item active">Edit City</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active"  role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('city-edit-post')}}">
                                    @CSRF
                                    <input value="{{$country_edit->id}}" type="hidden"  name="id">
                                    <div class="row">
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly value="{{$country_edit->company_code}}" id="c_name" name="comp_code" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required id="c_name" readonly value="{{$country_edit->company_name}}" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Country Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="country_code" value="{{$country_edit->country_code}}" required placeholder="Country Code" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Country Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="country_name" value="{{$country_edit->country_name}}" required placeholder="Country Name" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Province Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="province_code" required value="{{$country_edit->province_code}}" placeholder="Province Code" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Province Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="province_name" required value="{{$country_edit->province_name}}" placeholder="Province Name" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>City Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="city_code" required value="{{$country_edit->city_code}}" placeholder="City Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>City Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="city_name" required value="{{$country_edit->city_name}}" placeholder="City Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Default Selected</label>
                                                <select class="custom-select form-control " id="" name="status">
                                                    @if($country_edit->status == 'd')
                                                        <option value="">--- Choose ---</option>
                                                        <option value="d" selected>Default</option>
                                                    @else
                                                        <option value="" selected>--- Choose ---</option>
                                                        <option value="d">Default</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')

    <script>

        //var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $('#comp_code').change(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            //console.log($(this).val());
            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{url('/acc/company/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {
                    $("#c_name").val(data.html[0].company_name);


                }
            });

        });
    </script>
@endsection
