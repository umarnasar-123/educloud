@extends('layout.finance_main')
@section('title','Create Company Type')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Company Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('company-type-list')}}">Company Type Listing</a></li>
                    <li class="breadcrumb-item active">Create Company Type</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">


            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('create-company-type')}}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Code</label>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control " id="company_code" required id="" name="company_code">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($company_code as $key => $val)
                                                        <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Company Name" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Type Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_type_code" id="company_type_code" placeholder="Company Type Code" required>
                                            </div>
                                        </div>
                                        <div class="text-danger" id="company_type_code_error" >
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Type Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_type_name" id="company_type_name" placeholder="Company Type Name" required>
                                            </div>
                                        </div>
                                        <div class="text-danger" id="company_type_name_error" >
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
        $("#company_code").on('change',function (){

            $('#company_type_code').val('');
            $('#company_type_name').val('');
            $('#company_type_name').prop('readonly', false);
            $('#company_type_code_error').html('');
            $('#company_type_name_error').html('');

            var companyAccId = $("#company_code").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{url('/acc/company/name')}}",
                type: "POST",
                data: {_token:_token,
                    companyAccId:companyAccId},
                success: function (data) {
                    $("#company_name").val(data.html.company_name);
                }
            });
        });

        //Check Type Code
        $("#company_type_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_type_code = $('#company_type_code').val();
            var comp_code = $('#company_code').val();
            $.ajax({
                url: "{{url('/acc/type/check-code')}}",
                method: "POST",
                data: {'company_type_code': company_type_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#company_type_code_error').html('Duplicate data');
                        $('#company_type_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#company_type_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#company_type_name').prop('readonly', false);

                    }

                }
            });
        });


        //Check Type Name
        $("#company_type_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_type_name = $('#company_type_name').val();
            var comp_code = $('#company_code').val();
            $.ajax({
                url: "{{url('/acc/type/check-name')}}",
                method: "POST",
                data: {'company_type_name': company_type_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#company_type_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#company_type_name_error').html('');
                        $('#submitBtn').attr('disabled',false);

                    }

                }
            });
        })


    </script>
@endsection
