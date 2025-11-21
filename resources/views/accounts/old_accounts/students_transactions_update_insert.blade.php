@extends('layout.main')
@section('title','Student Transactions Update/insert')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Transactions Update/insert</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Student Transactions Update/insert</li>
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
                                <th>Transaction ID</th>
                                <th>Transaction Date</th>
                                <th>Voucher Type</th>
                                <th>Student ID</th>
                                <th>Voucher NO</th>
                                <th>Period Name</th>
                                <th>Debit</th>
                                <th>Credit</th>

                            </tr>
                            </thead>
                            <tbody>
                          {{--  @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_id }}</td>
                                    <td>{{ $transaction->id }}</td>
                                    <td>{{ $transaction->transaction_date }}</td>
                                    <td>{{ $transaction->student_id }}</td>
                                    <td>{{ $transaction->voucher_type }}</td>
                                    <td>{{ $transaction->voucher_no }}</td>
                                    <td>{{ $transaction->period_name }}</td>
                                    <td>{{ $transaction->debit }}</td>
                                    <td>{{ $transaction->credit }}</td>
                                </tr>
                            @endforeach--}}

                            @foreach($paginator as $key => $item)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{ $item->transaction_id }}</td>
{{--                                    <td>{{ $item->id }}</td>--}}
                                    <td>{{date('d M Y',strtotime($item->transaction_date))  }}</td>
                                    <td>{{ isset($item->voucher_type)?$item->voucher_type:'-' }}</td>
                                    <td>{{ isset($item->student_id)?$item->student_id:'-' }}</td>

                                    <td><a href="{{route("std-tran-voucher-details")}}?voucher_no={{$item->voucher_no}}">{{ isset($item->voucher_no)?$item->voucher_no:'-' }}</a></td>
                                    <td>{{ isset($item->period_name)?$item->period_name:'-' }}</td>
                                    <td>{{ $item->debit }}</td>
                                    <td>{{ $item->credit }}</td>
                                </tr>
                            @endforeach


                            </tbody>
                        </table>
                        <div class="pagination">
                            {{ $paginator }}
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
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');



        });






    </script>
@endsection
