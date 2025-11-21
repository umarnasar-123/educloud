@extends('layout.finance_main')
@section('title','Sub Gl Accounts To Budget Group Account List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Sub Gl Accounts To Budget Group Account List</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('subglaccounttobudgetgroupaccount-list')}}">Listing</a></li>
            </ol>
            <a href="{{ route('subglaccounttobudgetgroupaccount-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Create </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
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
                            <th>Sno</th>
                            <th>Company Code</th>
                            <th>Report Head Title</th>
                            <th>Report Class</th>
                            <th>Particulars of Head of Account</th>
                            <th>Budget Head of Account</th>
                            <th>Budget Account Type</th>
                            <th>Budget Group Account</th>
                            <th>Sub Gl Account</th>
                            <th>Created at</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>

                            @foreach ( $data_list as $key => $data )

                            <tr>

                                <td>{{++$key}}</td>

                                <td>

                                    {{ $data->company }} ({{$data->company_title}})

                                </td>

                                <td>{{ $data->report_head_title}} ({{$data->report_title}})</td>

                                <td>{{ $data->report_class}} ({{$data->report_class_title}})</td>

                                <td>{{ $data->particular_budget_head}} ({{$data->particular_title}})</td>

                                <td>{{ $data->budget_head_acc_code}} ({{$data->head_acc_title}})</td>

                                <td>{{ $data->budget_acc_type_code}} ({{$data->budget_acc_title}})</td>

                                <td>{{ $data->budget_group_acc_code}} ({{$data->budget_group_acc_title}})</td>

                                <td>{{ $data->sub_gl_acc_code}} ({{$data->sub_gl_acc_title}})</td>

                                <td>{{ $data->created_at}}</td>

                                <td>{{ $data->status}}</td>

                                <td><a href="{{route('subglaccounttobudgetgroupaccount-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td>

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
        // Setup - add a text input to each footer cell
        $('#example23 tfoot th').each(function() {
            var title = $(this).text();
            $(this).html('<input type="text" placeholder="Search ' + title + '" />');
        });

    });


    $(document).ready(function() {
        // responsive table
        $('#config-table').DataTable({
            responsive: true
        });
        $('#example23').DataTable({
            initComplete: function() {
                // Apply the search
                this.api()
                    .columns()
                    .every(function() {
                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function() {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            },
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel,').addClass(
            'btn btn-primary');
    });
</script>
@endsection
