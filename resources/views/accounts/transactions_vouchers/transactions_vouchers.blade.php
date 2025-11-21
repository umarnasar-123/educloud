@extends('layout.main')
@section('title','HU Transaction Vouchers')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor"><b>Transaction Vouchers</b></h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Transaction Vouchers</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">


            <div class="card">
                <ul class="nav nav-tabs customtab" role="tablist">
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="tab" href="#tab2" id="InvalidVouchers" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-user"></i>
                            </span>
                            <span class="hidden-xs-down"><b>InvalidVouchers</b></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" id="VouchersHistory" href="#tab2" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-user"></i>
                            </span>
                            <span class="hidden-xs-down"><b>VouchersHistory</b></span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" id="SearchVoucher" href="#tab3" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-email"></i>
                            </span>
                            <span class="hidden-xs-down"><b>SearchVoucher</b></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" id="LinkJV" href="#tab4" role="tab">
                            <span class="hidden-sm-up">
                                <i class="ti-email"></i>
                            </span>
                            <span class="hidden-xs-down"><b>LinkJV</b></span>
                        </a>
                    </li>
                </ul>
                <div class="card-body">
                    <h4 class="card-title">Bank Payment Vouchers</h4>
                    <form class="form pt-3">

                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2">
                                <div class="form-group">
                                    <label>Transaction Date</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-calendar"></i></span>
                                        </div>
                                        <input type="date" class="form-control"  name="transaction_date" placeholder="Transaction Date">
                                    </div>
                                </div>
                                    </div>
                                    <div class="col-md-3">
                                <div class="form-group">
                                    <label>Project</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Project" >
                                    </div>
                                </div>
                                    </div>
                                    <div class="col-md-3">
                                <div class="form-group">
                                    <label>Voucher Type</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Voucher Type" >
                                    </div>
                                </div>
                                    </div>
                                    <div class="col-md-2">
                                <div class="form-group">
                                    <label>Invoice No</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="number" class="form-control" placeholder="Invoice No" >
                                    </div>
                                </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Invoice Date</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon11"><i class="ti-calendar"></i></span>
                                                </div>
                                                <input type="date" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon11">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Account  </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control"  name="transaction_date" placeholder="Account">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Faculty</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Faculty" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Department</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Department" >
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label> Narration   </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control"  placeholder="Narration" name="transaction_date">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label> Pay To </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Pay To" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Cheque No</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Cheque No">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Cheque Date</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Cheque Date" >
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label> Item   </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control"  placeholder="Item" name="transaction_date">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Quantity </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Quantity" >
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Delivery Date</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Delivery Date" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Withholding Tax ID</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Withholding Tax ID" >
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Dr</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Dr" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Cr</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Cr">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                        <button type="submit" class="btn btn-dark">Cancel</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">Bank Payment Vouchers</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Acc ID</th>
                                <th>Accounts</th>
                                <th>Faculty</th>
                                <th>Dept</th>
                                <th>Detail Narration</th>
                                <th>Pay To</th>
                                <th>Cheque No display</th>
                                <th>Cheq. Date</th>
                                <th>Tax Category</th>
                                <th>Tax Amount</th>
                                <th>Dr</th>
                                <th>Cr</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Delivery Date</th>

                            </tr>
                            </thead>
                            <tbody id="sub_acc_details_data">
                            {{--                            <tr>--}}
                            {{--                                <td>1</td>--}}
                            {{--                                <td>12701</td>--}}
                            {{--                                <td>Systems</td>--}}
                            {{--                                <td>12701</td>--}}
                            {{--                                <td>Systems</td>--}}
                            {{--                            </tr>--}}



                            </tbody>
                        </table>
                    </div>
                </div>

            </div>


        </div>

    </div>

    <!--  modal1 -->
    <div id="responsive-modal1" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

<h1>1</h1>


                <div class="modal-footer">
                    {{--                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>--}}
                    <form method="post" action="javascript:0;" id="insert_form_noti">
                        @CSRF
                        <input type="hidden" name="noti_id" value="{{isset($last_notification->s_no)?$last_notification->s_no:0}}">
                        <button type="button" id="insert_noti_accept"
                                class="btn btn-danger waves-effect waves-light">
                            I Understand
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  modal2 -->
    <div id="responsive-modal2" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Important
                        Notice!{{isset($last_notification->title)?$last_notification->title:'-'}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                @if(isset($last_notification->ffile)&&$last_notification->ffile ==null)
                    <div class="modal-body">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>

                    </div>
                @elseif(isset($last_notification->ttype))
                    @if($last_notification->ttype=='jpeg'||$last_notification->ttype=='jpg')
                        <div class="modal-body" style="overflow: auto; ">
                            <p>
                                {{$last_notification->description}}
                            </p>

                            <img
                                style="width: 100%; "
                                src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></img>

                        </div>
                    @endif
                @else
                    <div class="modal-body" style="height:1000px; ">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>
                        @if(isset($last_notification->ffile))
                            <iframe style="width: 100%;height: 100%;"
                                    src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></iframe>

                        @endif

                    </div>
                @endif


                <div class="modal-footer">
                    {{--                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>--}}
                    <form method="post" action="javascript:0;" id="insert_form_noti">
                        @CSRF
                        <input type="hidden" name="noti_id" value="{{isset($last_notification->s_no)?$last_notification->s_no:0}}">
                        <button type="button" id="insert_noti_accept"
                                class="btn btn-danger waves-effect waves-light">
                            I Understand
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  moda3 -->
    <div id="responsive-modal3" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Important
                        Notice!{{isset($last_notification->title)?$last_notification->title:'-'}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                @if(isset($last_notification->ffile)&&$last_notification->ffile ==null)
                    <div class="modal-body">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>

                    </div>
                @elseif(isset($last_notification->ttype))
                    @if($last_notification->ttype=='jpeg'||$last_notification->ttype=='jpg')
                        <div class="modal-body" style="overflow: auto; ">
                            <p>
                                {{$last_notification->description}}
                            </p>

                            <img
                                style="width: 100%; "
                                src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></img>

                        </div>
                    @endif
                @else
                    <div class="modal-body" style="height:1000px; ">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>
                        @if(isset($last_notification->ffile))
                            <iframe style="width: 100%;height: 100%;"
                                    src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></iframe>

                        @endif

                    </div>
                @endif


                <div class="modal-footer">
                    {{--                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>--}}
                    <form method="post" action="javascript:0;" id="insert_form_noti">
                        @CSRF
                        <input type="hidden" name="noti_id" value="{{isset($last_notification->s_no)?$last_notification->s_no:0}}">
                        <button type="button" id="insert_noti_accept"
                                class="btn btn-danger waves-effect waves-light">
                            I Understand
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  modal4 -->
    <div id="responsive-modal4" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Important
                        Notice!{{isset($last_notification->title)?$last_notification->title:'-'}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                @if(isset($last_notification->ffile)&&$last_notification->ffile ==null)
                    <div class="modal-body">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>

                    </div>
                @elseif(isset($last_notification->ttype))
                    @if($last_notification->ttype=='jpeg'||$last_notification->ttype=='jpg')
                        <div class="modal-body" style="overflow: auto; ">
                            <p>
                                {{$last_notification->description}}
                            </p>

                            <img
                                style="width: 100%; "
                                src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></img>

                        </div>
                    @endif
                @else
                    <div class="modal-body" style="height:1000px; ">
                        <p>
                            {{isset($last_notification->description)?$last_notification->description:'-'}}
                        </p>
                        @if(isset($last_notification->ffile))
                            <iframe style="width: 100%;height: 100%;"
                                    src="{{url('/')}}/public/notification_files/{{$last_notification->ffile}}"></iframe>

                        @endif

                    </div>
                @endif


                <div class="modal-footer">
                    {{--                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>--}}
                    <form method="post" action="javascript:0;" id="insert_form_noti">
                        @CSRF
                        <input type="hidden" name="noti_id" value="{{isset($last_notification->s_no)?$last_notification->s_no:0}}">
                        <button type="button" id="insert_noti_accept"
                                class="btn btn-danger waves-effect waves-light">
                            I Understand
                        </button>
                    </form>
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
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');



            $("#InvalidVouchers").click(function(){
                $('#responsive-modal1').modal('show');
            });


            $("#VouchersHistory").click(function(){
                $('#responsive-modal2').modal('show');
            });


            $("#SearchVoucher").click(function(){
                $('#responsive-modal3').modal('show');
            });


            $("#LinkJV").click(function(){
                $('#responsive-modal4').modal('show');
            });
        });




    </script>
@endsection
