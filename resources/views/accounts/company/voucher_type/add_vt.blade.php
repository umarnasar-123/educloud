@extends('layout.finance_main')
@section('title','Create Voucher Type')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Voucher Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('vt-list')}}">Voucher Type List</a></li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('vt-post')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-4" >
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <select class="custom-select form-control " id="comp_code" required name="comp_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach($company_code as $key => $val)
                                                    <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="c_name" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4"></div>
                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Voucher Type Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="vt_code" required id="vt_code" placeholder="Voucher Type Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label>Voucher Type Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="vt_name" required id="vt_name" placeholder="Voucher Type Name">
                                                </div>
                                            </div>
                                        </div>


                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>SNO</th>
                                <th>Company Code</th>
                                <th>Company Name</th>
                                <th>Voucher Type Code</th>
                                <th>Voucher Type Name</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $voucher_list as $key => $row )
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$row->company_code}}</td>
                                    <td>{{$row->company_name}}</td>
                                    <td>{{$row->vt_code}}</td>
                                    <td>{{$row->vt_name}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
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

            var companyAccId = $(this).val();
            
            $.ajax({
                url: "{{url('/acc/get/company/name')}}",
                method: "GET",
                data: {'companyAccId': companyAccId},
                success: function (data) {
                    $("#c_name").val(data.company_name);

                }
            });

        });
    </script>
@endsection
