@extends('layout.main')
@section('title','HU Chart Of Accounts')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Chart Of Accounts</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Chart Of Accounts</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Main Account</label>
                                <select class="form-control custom-select" id="main-acc" name="mainAccId">
                                    <option>--Select your Main Account--</option>
                                    @foreach($main_acc as $key => $val)
                                        <option value="{{$val->main_account_id}}">{{$val->main_account_title}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <a href="{{route('add-modify-main-heads')}}"  class="btn btn-primary"><i class="fa fa-plus-circle"></i>Add/Modify Main Account</a>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sub Account</label>
                                <select class="form-control custom-select" id="sub_module_id" name="subAccId">
                                    <option>--Select your Sub Account--</option>

                                </select>
                            </div>
                            <a href="{{route('add-modify-sub-heads')}}"  class="btn btn-primary"><i class="fa fa-plus-circle"></i>Add/Modify Sub Account</a>
                            <a href="#"  class="btn btn-primary"><i class="fa fa-plus-circle"></i>Add Details Account</a>
                        </div>

                    </div>

                    {{--                        <button type="submit" class="btn btn-primary">Submit</button>--}}

                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">Chart Of Accounts</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Account ID</th>
                                <th>Manual ID</th>
                                <th>Account Title</th>
                                <th>Account Status</th>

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


            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $('#main-acc').change(function () {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                console.log($(this).val());
                var mainAccId = $(this).val();
                if (mainAccId == '--Select your Main Account--') {
                    $("#sub_module_id").html('<option>--Select your Sub Account--</option>');
                    return;
                }
                $.ajax({
                    url: "{{url('/sub/chart/of/acc')}}",
                    method: "POST",
                    data: {'mainAccId': mainAccId},
                    success: function (data) {
                        $("#sub_module_id").html(data.html);
                    }
                });

            });

            //var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $('#sub_module_id').change(function () {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                console.log($(this).val());
                var subAccId = $(this).val();
                $.ajax({
                    url: "{{url('/sub/chart/of/acc/details')}}",
                    method: "POST",
                    data: {'subAccId': subAccId},
                    success: function (data) {
                        $("#sub_acc_details_data").html(data.html);

                    }
                });

            });


        });


    </script>
@endsection
