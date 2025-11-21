@extends('layout.main')
@section('title','Map IS BS')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Maping for IncomeStatement / BalanceSheet</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Maping for IncomeStatement / BalanceSheet</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">

                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Code</th>
                                <th>Group Title</th>
                                <th>Group Title Sub</th>
                                <th>Type</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($map_master as $key => $val)
                                                        <tr>
                                                            <td>{{++$key}}</td>
                                                            <td>{{$val->code}}</td>
                                                            <td>{{$val->group_title}}</td>
                                                            <td>{{$val->group_title_sub}}</td>
                                                            <td>{{$val->type}}</td>
                                                        </tr>

                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>


        </div>
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">Non Mapping Accounts</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example231"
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


            $('#example231').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });






    </script>
@endsection
