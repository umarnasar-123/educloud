@extends('layout.finance_main')
@section('title','Create Province')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Province</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('province-list')}}">Province List</a></li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('province-create-post')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <select class="custom-select form-control " id="comp_code" required id="" name="comp_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach($company_code as $key => $val)
                                                    <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                                @endforeach

                                            </select>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="c_name" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Country Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="country_code" required id="country_code" placeholder="Country Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Country Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="country_name" required id="country_name" placeholder="Country Name">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Province Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="province_code" name="province_code" required placeholder="Province Code">
                                                </div>
                                                <div class="text-danger" id="province_code_error" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Province Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="province_name" name="province_name" required placeholder="Province Name">
                                                </div>
                                                <div class="text-danger" id="province_name_error" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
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
        $('#comp_code').change(function () {

            $('#province_code').val('');
            $('#province_name').val('');
            $('#province_name').prop('readonly', false);
            $('#province_code_error').html('');
            $('#province_name_error').html('');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{url('/acc/company/country/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {
                    $("#c_name").val(data.response.data.company_name);
                    $("#country_code").val(data.response.data.country_code);
                    $("#country_name").val(data.response.data.country_name);


                }
            });

        });


        //Check Province Code
        $("#province_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var province_code = $('#province_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/province/check-code')}}",
                method: "POST",
                data: {'province_code': province_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#province_code_error').html('Duplicate data');
                        $('#province_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#province_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#province_name').prop('readonly', false);

                    }

                }
            });
        })


        //Check Province Name
        $("#province_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var province_name = $('#province_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/province/check-name')}}",
                method: "POST",
                data: {'province_name': province_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#province_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#province_name_error').html('');
                        $('#submitBtn').attr('disabled',false);

                    }

                }
            });
        })
    </script>
@endsection
