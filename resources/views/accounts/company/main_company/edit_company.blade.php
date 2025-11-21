@extends('layout.finance_main')
@section('title','Edit Company Profile')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Company Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('company-list')}}">Company Listing</a></li>
                    <li class="breadcrumb-item active">Edit Company Profile</li>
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
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-company')}}">
                                @CSRF
                                <input type="hidden" name="id" value="{{request('id')}}">
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <input type="text" name="company_code" id="comp_code"  required class="form-control" value="{{$record->company_code}}" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="company_name" id="c_name"  required class="form-control" placeholder="Company Name" value="{{$record->company_name}}" readonly>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Registration Status</label>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control" id="company_reg_status" name="company_reg_status">
                                                    <option value="">--- Choose ---</option>
                                                    @if( $record->company_reg_status == 'Active' )
                                                        <option value="Active" selected>Active</option>
                                                        <option value="Inactive">Inactive</option>
                                                    @else
                                                        <option value="Active">Active</option>
                                                        <option value="Inactive" selected>Inactive</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Nature</label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="company_nature" id="company_nature"  required class="form-control" placeholder="Company Nature" value="{{$record->company_nature}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->


                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Type</label>
                                            <div class="input-group mb-3">
                                                    <input type="text" name="company_type" id="company_type"  required class="form-control" placeholder="Company Type" value="{{$record->company_type}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Upload Company Incorporate Certificate</label>
                                            <div class="input-group mb-3">
                                                <input type="file" class="form-control" id="company_incorporate_certificate" name="company_incorporate_certificate" placeholder="Upload Company Incorporate Certificate" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>National Tax No. (NTN)</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_ntn" name="company_ntn" placeholder="National Tax No. (NTN)" value="{{$record->company_ntn}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Upload NTN Certificate</label>
                                            <div class="input-group mb-3">
                                                <input type="file" class="form-control" id="company_ntn_certificate" name="company_ntn_certificate" placeholder="">
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->


                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>General Sales Tax (GST) No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_gst" name="company_gst" placeholder="General Sales Tax (GST) No" value="{{$record->company_gst}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Service Sales Tax (SST) No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_sst" name="company_sst" placeholder="Service Sales Tax (SST) No" value="{{$record->company_sst}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Pakistan Singal Window (PSW) No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_psw" name="company_psw" placeholder="Pakistan Singal Window (PSW) No" value="{{$record->company_psw}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Address</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_address" name="company_address" placeholder="Company Address" value="{{$record->company_address}}">
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Phone No. 1</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control" min="0"  id="company_phone_1" name="company_phone_1" placeholder="Phone No. 1" value="{{$record->company_phone_1}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Phone No. 2</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control" min="0" id="company_phone_2" name="company_phone_2" placeholder="Phone No. 2" value="{{$record->company_phone_2}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Fax No</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control" min="0" id="company_fax" name="company_fax" placeholder="Fax No" value="{{$record->company_fax}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Email 1</label>
                                            <div class="input-group mb-3">
                                                <input type="email" class="form-control" id="company_email_1" name="company_email_1" placeholder="Email 1" value="{{$record->company_email_1}}">
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Email 2</label>
                                            <div class="input-group mb-3">
                                                <input type="email" class="form-control" id="company_email_2" name="company_email_2" placeholder="Email 2" value="{{$record->company_email_2}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Official Website</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="company_website" name="company_website" placeholder="Official Website" value="{{$record->company_website}}" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Currency</label>
                                            <div class="input-group mb-3">
                                                    <input type="text" name="company_currency" id="company_currency"  required class="form-control" placeholder="Company Currency" value="{{$record->company_currency}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Country</label>
                                            <div class="input-group mb-3">
                                                    <input type="text" name="company_country" id="company_country"  required class="form-control" placeholder="Company Country" value="{{$record->company_country}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Province / State</label>
                                            <div class="input-group mb-3">
                                                    <input type="text" name="company_state" id="company_state"  required class="form-control" placeholder="Company Province / State" value="{{$record->company_state}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>City</label>
                                            <div class="input-group mb-3">
                                                    <input type="text" name="company_city" id="company_city"  required class="form-control" placeholder="Company City" value="{{$record->company_city}}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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

            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
                $("#company_reg_status").val('');
                $("#company_nature").val('');
                $("#company_type").val('');
                $("#company_incorporate_certificate").val('');
                $("#company_ntn").val('');
                $("#company_ntn_certificate").val('');
                $("#company_gst").val('');
                $("#company_sst").val('');
                $("#company_psw").val('');
                $("#company_address").val('');
                $("#company_phone_1").val('');
                $("#company_phone_2").val('');
                $("#company_fax").val('');
                $("#company_email_1").val('');
                $("#company_email_2").val('');
                $("#company_website").val('');

                $("#company_currency").val('');
                $("#company_country").val('');
                $("#company_state").val('');
                $("#company_city").val('');
            }
            $.ajax({
                url: "{{url('/acc/companies/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {
                    $("#c_name").val(data.response.data.company_name);
                    $("#company_nature").val(data.response.data.company_nature_name);
                    $("#company_type").val(data.response.data.company_type_name);
                    $("#company_currency").val(data.response.data.company_currency_name);
                    $("#company_country").val(data.response.data.country_name);
                    $("#company_state").val(data.response.data.province_name);
                    $("#company_city").val(data.response.data.city_name);


                }
            });

        });
    </script>
@endsection
