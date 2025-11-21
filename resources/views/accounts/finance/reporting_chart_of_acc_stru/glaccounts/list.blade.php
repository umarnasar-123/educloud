@extends('layout.finance_main')
@section('title','GL Accounts List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">GL Accounts List</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('glaccounts-list')}}">
                    Listing</a></li>
            </ol>
            <a href="{{ route('glaccounts-create') }}" class="btn btn-success  d-lg-block m-l-15">
                Create GL Accounts</a>

                <a href="{{ route('glaccounts-report-pdf') }}" target="_blank" class="btn btn-info d-lg-block m-l-15">
                    Chart Of Account Report</a>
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

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>SNO</th>
                            <th>Company</th>
                            <th>Chart Of Account</th>
                            <th>Report Head Title</th>
                            <th>Report Class</th>
                            <th>Particulars of Head of Account</th>
                            <th>Head of Account</th>
                            <th>Account Type</th>
                            <th>Group Account</th>
                            <th>GL Accounts Nature</th>
                            <th>GL Account</th>
                            <th>Created at</th>
                            <th>Status</th>
                            <th>Edit</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $data )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>({{ $data->company }}) {{ $data->company_title }}</td>
                                <td>({{ $data->chart_of_acc_id }}) {{ $data->chart_of_acc_title }}</td>
                                <td>({{ $data->report_head_title }}) {{ $data->report_head_title_title }}</td>
                                <td>({{ $data->report_class }}) {{ $data->report_class_title }}</td>
                                <td>({{ $data->p_head_acc }}) {{ $data->p_head_acc_title }}</td>
                                <td>({{ $data->assign_head_acc }}) {{ $data->head_acc_title }}</td>
                                <td>({{ $data->head_acc_type }}) {{ $data->head_acc_type_title }}</td>
                                <td>({{ $data->group_acc_is_bs }}) {{ $data->group_acc_is_bs_title }}</td>
                                <td>({{ $data->gl_acc_nature_code }}) {{ $data->gl_acc_nature_title }}</td>
                                <td>({{ $data->gl_acc_code }}) {{ $data->gl_acc }}</td>
                                <td>{{$data->created_at}}</td>
                                <td>{{ $data->status }}</td>
                                <td><a href="{{route('glaccounts-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td>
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
<script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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

        $('#example23').DataTable({
            // responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
    });
</script>
@endsection
