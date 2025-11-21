@extends('layout.finance_main')
@section('title','Create Country')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Country</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('country-list')}}">Country List</a></li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('country-create-post')}}">
                                @CSRF
                                <div class="row">
                                    <div class="form-group">
                                        <label>Company Code</label>
                                        <select class="custom-select form-control " id="comp_code" required name="comp_code">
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
                                                <input type="text" class="form-control" readonly required id="c_name" name="comp_name" placeholder="Company Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Country Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="country_code" id="country_code" required placeholder="Country Code">
                                            </div>
                                            <div class="text-danger" id="country_code_error" ></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Country Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="country_name" id="country_name" required placeholder="Country Name">
                                            </div>
                                            <div class="text-danger" id="country_name_error" ></div>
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

        $('#country_code').val('');
        $('#country_name').val('');
        $('#country_name').prop('readonly', false);
        $('#country_code_error').html('');
        $('#country_name_error').html('');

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
                //console.log(data);
                $.each(data.html, function (i,v){
                    //console.log(v);
                    $("#c_name").val(v.company_name);
                })
                $("#c_name").val(data.html.company_name);


            }
        });

    });


    //Check Country Code
    $("#country_code").on("keyup",function (){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var country_code = $('#country_code').val();
        var comp_code = $('#comp_code').val();
        $.ajax({
            url: "{{url('/acc/country/check-code')}}",
            method: "POST",
            data: {'country_code': country_code,
                'comp_code':comp_code
            },
            success: function (data) {

                if(data.response.code==200) {
                    $('#country_code_error').html('Duplicate data');
                    $('#country_name').prop('readonly', true);
                    $('#submitBtn').attr('disabled',true);

                } if(data.response.code==201){
                    $('#country_code_error').html('');
                    $('#submitBtn').attr('disabled',false);
                    $('#country_name').prop('readonly', false);

                }

            }
        });
    })


    //Check Country Name
    $("#country_name").on("keyup",function (){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var country_name = $('#country_name').val();
        var comp_code = $('#comp_code').val();
        $.ajax({
            url: "{{url('/acc/country/check-name')}}",
            method: "POST",
            data: {'country_name': country_name,
                'comp_code':comp_code
            },
            success: function (data) {

                if(data.response.code==200) {
                    $('#country_name_error').html('Duplicate data');
                    $('#submitBtn').attr('disabled',true);

                } if(data.response.code==201){
                    $('#country_name_error').html('');
                    $('#submitBtn').attr('disabled',false);


                }

            }
        });
    })
</script>
@endsection
