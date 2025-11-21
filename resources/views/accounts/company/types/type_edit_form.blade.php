@extends('layout.finance_main')
@section('title','Edit Company Type')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Company Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Company Type</li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-company-type')}}">
                                @CSRF
                                <div class="row">
<input type="hidden" name="id" value="{{request('id')}}">


                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Code</label>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control " id="company_code" required id="" name="company_code">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($company_code as $key => $val)
                                                        <option value="{{$val->company_code}}" {{($val->company_code==$record->company_code) ? 'selected' : '' }}>{{$val->company_code}}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_name" value="{{$record->company_name}}" id="company_name" placeholder="Company Name" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Type Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_type_code" value="{{$record->company_type_code}}" placeholder="Company Type Code" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Type Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_type_name" value="{{$record->company_type_name}}" placeholder="Company Type Name" required>
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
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

            var companyAccId = $("#company_code").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{url('/acc/company/name')}}",
                type: "POST",
                data: {_token:_token,
                    companyAccId:companyAccId},
                success: function (data) {
                    $("#company_name").val(data.html);
                }
            });
        });

    </script>
@endsection
