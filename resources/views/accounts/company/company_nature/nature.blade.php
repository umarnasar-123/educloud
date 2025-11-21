@extends('layout.finance_main')
@section('title','Create Company Nature')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Company Nature</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('company-nature-list')}}">Company Nature List</a></li>

                    <li class="breadcrumb-item active">Create Company Nature</li>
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
                        <div class="tab-pane active"  role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('company-nature-post')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <select class="custom-select form-control comp_code_check" id="comp_code" required  name="company_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach($company_code as $key => $val)
                                                <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                                @endforeach

                                            </select>
                                            <div class="text-danger" id="company_code_error" >
                                            @if( $errors->first('company_code') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_code') }}
                                                </div>
                                            @endif
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" required readonly id="c_name" name="company_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                            @if( $errors->first('company_name') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_name') }}
                                                </div>
                                            @endif

                                        </div>
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Nature Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="company_nature_code_check" name="company_nature_code" required placeholder="Nature Code">
                                                </div>
                                            </div>
                                            <div class="text-danger" id="company_nature_code_error" ></div>
                                            </div>
                                            @if( $errors->first('company_nature_code') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_nature_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Nature Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="company_nature_name" name="company_nature_name" required placeholder="Nature Name">
                                                </div>
                                            </div>
                                            <div class="text-danger" id="company_nature_name_error" ></div>
                                            </div>
                                            @if( $errors->first('company_nature_name') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_nature_name') }}
                                                </div>
                                            @endif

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
            console.log($(this).val());
            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{url('/acc/company/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},

                success: function (data) {
                     $("#c_name").val(data.html.company_name);


                }
            });

        });







        //Check nature Code
        $("#company_nature_code_check").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var nature = $('#company_nature_code_check').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/company/nature/check-code')}}",
                method: "POST",
                data: {'natureId': nature,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {

                        $('#company_nature_code_error').html('Duplicate data');
                        $('#company_nature_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){

                        $('#company_nature_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#company_nature_name').prop('readonly', false);

                    }

                }
            });
        })


        //Check Nature Name
        $("#company_nature_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var natureName = $('#company_nature_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/company/nature/check-name')}}",
                method: "POST",
                data: {'natureName': natureName,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        alert('200');
                        $('#company_nature_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        alert('201');
                        $('#company_nature_name_error').html('');
                        $('#submitBtn').attr('disabled',false);

                    }

                }
            });
        })



        $(".comp_code_check").change(function (){

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/company/code/check')}}",
                method: "POST",
                data: {
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {

                        $('#company_code_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){

                        $('#company_code_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        })
    </script>
@endsection
