@extends('layout.main')
@section('title','University Vehicles Detail')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">University Vehicles Detail</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">University Vehicles Detail</li>
                </ol>
                {{--<a href="{{route('add-vehicle')}}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Add Vehicle</a>--}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-b-0">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs customtab" role="tablist">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)" role="button" aria-haspopup="true" aria-expanded="false">
                            <span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Vehicle Registration</span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" id="dropdown1-tab" href="#dropdown1" role="tab" data-toggle="tab" aria-controls="dropdown1">Listing</a>
                            <a class="dropdown-item" id="dropdown2-tab" href="{{route('add-vehicle')}}">Add New</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)" role="button" aria-haspopup="true" aria-expanded="false">
                            <span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Enter Vehicle Maintenance</span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" id="dropdown3-tab" href="#dropdown2" role="tab" data-toggle="tab" aria-controls="dropdown2">Listing</a>
                            <a class="dropdown-item" id="dropdown4-tab" href="{{route('add-vehicle-maintenance')}}">Add New</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-email"></i>
                            </span>
                            <span class="hidden-xs-down">Summarized Maintenance Report</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-email"></i>
                            </span>
                            <span class="hidden-xs-down">Detail Maintenance Report</span>
                        </a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active" id="dropdown1" role="tabpanel">
                        <div class="p-20">
                            <div class="table-responsive m-t-40">

                                <table id=""
                                       class="display table table-hover table-striped table-bordered example23"
                                       cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>Vehicle Reg No</th>
                                        <th>Model</th>
                                        <th>Make</th>
                                        <th>Color</th>
                                        <th>Chassis No</th>
                                        <th>Tax Paid Upto</th>
                                        <th>Km Driven</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($listVehicles as $lv)
                                        <tr>
                                            <td>{{$lv->vehicle_reg_no}}</td>
                                            <td>{{$lv->model}}</td>
                                            <td>{{$lv->make}}</td>
                                            <td>{{$lv->color}}</td>
                                            <td>{{$lv->chassis_no}}</td>
                                            <td>{{date('d-M-Y',strtotime($lv->tax_paid_upto))}}</td>
                                            <td>{{$lv->km_driven}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane  p-20" id="dropdown2" role="tabpanel">
                        <div class="table-responsive m-t-40">

                            <table id=""
                                   class="display table table-hover table-striped table-bordered example23"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Vehicle Reg No</th>
                                    <th>Transaction Date</th>
                                    <th>Type</th>
                                    <th>Maintenace Detail</th>
                                    <th>Vender</th>
                                    <th>Driver Name</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($listMaintenance as $lm)
                                    <tr>
                                        <td>{{$lm->vehicle_reg_no}}</td>
                                        <td>{{date('d-M-Y', strtotime($lm->transaction_date))}}</td>
                                        <td>{{$lm->type}}</td>
                                        <td>{{$lm->maintenace_detail}}</td>
                                        <td>{{$lm->vender}}</td>
                                        <td>{{$lm->driver_name}}</td>
                                        <td>{{$lm->amount}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="tab3" role="tabpanel">
                        <div class="p-20">
                            <div class="row">
                                <div class="col-md-6" >
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <div class="input-group mb-3">
                                            <input type="date" class="form-control" name="fDate" id="fDate" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6" >
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <div class="input-group mb-3">
                                            <input type="date" class="form-control" name="tDate" id="tDate" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                            <div class="table-responsive m-t-40">

                                <table id="exampleReport"
                                       class="display table table-hover table-striped table-bordered"
                                       cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>Vehicle Reg No</th>
                                        <th>Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody id="maintenanceReport">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="tab4" role="tabpanel">
                        <div class="p-20">
                            <div class="row">
                                <div class="col-md-6" >
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <div class="input-group mb-3">
                                            <input type="date" class="form-control" name="fDate" id="f_Date" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6" >
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <div class="input-group mb-3">
                                            <input type="date" class="form-control" name="tDate" id="t_Date" placeholder="Model" aria-label="Model" value="" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button id="submit_Btn" type="button" class="btn btn-success mr-2">Submit</button>
                            <div id="maintenanceDetailReport" class="table-responsive m-t-40">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function() {
            // responsive table

            $('.example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

            $("#submitBtn").on('click',function (){
                var fDate = $("#fDate").val();
                var tDate = $("#tDate").val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                //Ajax Request
                $.ajax({
                    url: "{{ route('vehicle-maintenance-report') }}",
                    type: "POST",
                    data: {_token:_token,
                        fDate:fDate,
                        tDate:tDate},
                    success: function (data) {
                        $("#maintenanceReport").html(data);

                        $('#exampleReport').DataTable();
                    }
                });
                //Ajax Request
            });


            $("#submit_Btn").on('click',function (){
                var f_Date = $("#f_Date").val();
                var t_Date = $("#t_Date").val();
                var _token = $('meta[name="csrf-token"]').attr('content');

                //Ajax Request
                $.ajax({
                    url: "{{ route('vehicle-maintenance-detail-report') }}",
                    type: "POST",
                    data: {_token:_token,
                        f_Date:f_Date,
                        t_Date:t_Date},
                    success: function (data) {
                        $("#maintenanceDetailReport").html(data);

                        $('#exampleReport2').DataTable();
                    }
                });
                //Ajax Request
            });
        });
    </script>
@endsection
