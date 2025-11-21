@extends('layout.main')
@section('title','Add And Modify Sub Accounts Heads')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Add And Modify Sub Accounts Heads</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('chart-of-acc')}}">Chart Of Accounts</a></li>
                    <li class="breadcrumb-item active">Add And Modify Sub Accounts Heads</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">Already Define Sub Chart of Accounts</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Sub Account ID</th>
                                <th>Main</th>
                                <th>Sub Account Title</th>

                            </tr>
                            </thead>
                            <tbody id="#">

                            @foreach($sub_acc as $key => $val)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$val->sub_account_id}}</td>
                                    <td>{{$val->main_account_title}}</td>

                                    <td>{{$val->sub_account_title}}</td>

                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>


        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Define New Sub Chart of account</h4>
                    <form class="mt-4" method="POST" action="{{route('add-modify-sub-heads-post')}}">
                        @csrf
                        <div class="form-group">
                                <label>Sub Account Title</label>
                            <input type="text" class="form-control" required name="sub_acc_title" placeholder="Enter Sub Account Title">
                            @if( $errors->first('sub_acc_title') )
                                <div class="text-danger">
                                    {{ $errors->first('sub_acc_title') }}
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Main Account</label>
                                <select class="form-control custom-select" required  name="main_account_id">
                                    <option value="">--Select your Main Account--</option>
                                    @foreach($main_acc as $key => $val)
                                        <option value="{{$val->main_account_id}}">{{$val->main_account_title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if( $errors->first('main_account_id') )
                                <div class="text-danger">
                                    {{ $errors->first('main_account_id') }}
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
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


        });


    </script>
@endsection
