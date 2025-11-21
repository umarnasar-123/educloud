@extends('layout.finance_main')
@section('title','Create Currency')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Currency</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('currency-list')}}">Currency List</a></li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('currency-create-post')}}">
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
                                            <div class="form-group" >
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly id="c_name" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Currency Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check-currency-code" name="company_currency_code" required placeholder="Currency Code">
                                                </div>
                                            </div>
                                            <div class="text-danger" id="company_currency_code_error" ></div>
                                            </div>

                                            @if( $errors->first('company_currency_code') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_currency_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Currency Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check-currency-name" name="company_currency_name"  required placeholder="Currency Name">
                                                </div>
                                            </div>
                                            <div class="text-danger" id="company_currency_name_error" ></div>
                                            </div>
                                            @if( $errors->first('company_currency_name') )
                                                <div class="text-danger">
                                                    {{ $errors->first('company_currency_name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label>Default Selected</label>
                                            <select class="custom-select form-control"   name="status">
                                                <option value="">--- Choose ---</option>
                                                <option value="d">Default Currency</option>

                                            </select>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit"  class="btn btn-success mr-2">Submit</button>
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

            $('#check-currency-code').val('');
            $('#check-currency-name').val('');
            $('#check-currency-name').prop('readonly', false);
            $('#company_currency_code_error').html('');
            $('#company_currency_name_error').html('');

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
                    $("#c_name").val(data.html.company_name);
                }
            });

        });

        //Check Currency Code
        $("#check-currency-code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var currency = $('#check-currency-code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/currency/check-code')}}",
                method: "POST",
                data: {'currencyId': currency,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#company_currency_code_error').html('Duplicate data');
                        $('#check-currency-name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#company_currency_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#check-currency-name').prop('readonly', false);

                    }

                }
            });
        })


        //Check Currency Name
        $("#check-currency-name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var currencyName = $('#check-currency-name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/currency/check-name')}}",
                method: "POST",
                data: {'currencyName': currencyName,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#company_currency_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#company_currency_name_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        })
    </script>
@endsection
