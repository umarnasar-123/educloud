@extends('layout.finance_main')
@section('title','Edit Company Nature')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Company Nature</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('company-nature-list')}}">Company Nature List</a></li>

                    <li class="breadcrumb-item active">Edit Company Nature</li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('company-nature-edit-post')}}">
                                    @CSRF
                                    <input value="{{$nature_edit_data->id}}" type="hidden"  name="id">
                                    <div class="row">
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly value="{{$nature_edit_data->company_code}}" id="c_name" name="comp_code" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required id="c_name" readonly value="{{$nature_edit_data->company_name}}" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Nature Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="nature_code" value="{{$nature_edit_data->company_nature_code}}" required placeholder="Nature Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Nature Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="nature_name" value="{{$nature_edit_data->company_nature_name}}" required placeholder="Nature Name">
                                                </div>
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
                    $("#c_name").val(data.html);


                }
            });

        });
    </script>
@endsection
