@extends('layout.finance_main')
@section('title', 'Create City')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create City</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('city-list') }}">City List</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('city-create-post') }}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Company Code</label>
                                                <select class="custom-select form-control " id="comp_code" required
                                                    name="comp_code">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach ($company_code as $key => $val)
                                                        <option value="{{ $val->company_code }}">{{ $val->company_code }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="c_name"
                                                        name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Country Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="country_code"
                                                        required id="country_code" placeholder="Country Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Country Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="country_name"
                                                        required id="country_name" placeholder="Country Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Province Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control " id="province_code" required
                                                        name="province_code">
                                                        <option value="">--- Choose ---</option>
                                                    </select>
                                                    {{-- <input type="text" class="form-control" name="province_code" required
                                                        id="province_code" placeholder="Province Code" readonly> --}}
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Province Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="province_name" required
                                                        id="province_name" placeholder="Province Name" readonly>
                                                </div>
                                            </div>
                                        </div> --}}

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>City Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="city_code"
                                                        name="city_code" required placeholder="City Code">
                                                </div>
                                                <div class="text-danger" id="city_code_error">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>City Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="city_name"
                                                        name="city_name" required placeholder="City Name">
                                                </div>
                                                <div class="text-danger" id="city_name_error">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Default Selected</label>
                                                <select class="custom-select form-control " id="" name="status">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="d">Default</option>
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


        $("#province_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var province_code = $('#province_code').val();
            $.ajax({
                url: "{{ url('') }}",
                method: "POST",
                data: {
                    'province_code': province_code,
                },
                success: function(data) {
                    $('#province_name').val(data.response.province_name);
                }
            });
        })


        $('#comp_code').change(function() {

            $('#city_code').val('');
            $('#city_name').val('');
            $('#city_name').prop('readonly', false);
            $('#city_code_error').html('');
            $('#city_name_error').html('');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var companyAccId = $(this).val();
            if (companyAccId == '') {
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{ url('/acc/company/city/name') }}",
                method: "POST",
                data: {
                    'companyAccId': companyAccId
                },
                success: function(data) {
                    $("#c_name").val(data.response.data.company_name);
                    $("#country_code").val(data.response.data.country_code);
                    $("#country_name").val(data.response.data.country_name);
                    // $("#province_code").val(data.response.data.province_code);
                    $("#province_name").val(data.response.data.province_name);
                    $("#province_code").html(data.response.province_dropdown);
                }
            });

        });


        //Check City Code
        $("#city_code").on("keyup", function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var city_code = $('#city_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{ url('/acc/city/check-code') }}",
                method: "POST",
                data: {
                    'city_code': city_code,
                    'comp_code': comp_code
                },
                success: function(data) {

                    if (data.response.code == 200) {
                        $('#city_code_error').html('Duplicate data');
                        $('#city_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled', true);

                    }
                    if (data.response.code == 201) {
                        $('#city_code_error').html('');
                        $('#submitBtn').attr('disabled', false);
                        $('#city_name').prop('readonly', false);
                    }
                }
            });
        })


        //Check City Name
        $("#city_name").on("keyup", function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var city_name = $('#city_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{ url('/acc/city/check-name') }}",
                method: "POST",
                data: {
                    'city_name': city_name,
                    'comp_code': comp_code
                },
                success: function(data) {

                    if (data.response.code == 200) {
                        $('#city_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled', true);

                    }
                    if (data.response.code == 201) {
                        $('#city_name_error').html('');
                        $('#submitBtn').attr('disabled', false);

                    }

                }
            });
        })
    </script>
@endsection
