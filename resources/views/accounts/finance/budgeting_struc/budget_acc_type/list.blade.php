@extends('layout.finance_main')
@section('title','Budget Account Type List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Budget Account Type List</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('budgetaccounttype-list')}}">Budget Account Type Listing </a></li>
            </ol>
            <a href="{{ route('budgetaccounttype-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Create Budget Account Type</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
       
        @if (session()->has('success'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                    aria-label="Success:">
                    <use xlink:href="#check-circle-fill" />
                </svg>
                {{ session()->get('success') }}
            </div>
        @endif

        @if (session()->has('errorss'))
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" style="width: 26px; height: 16px; margin-top: -1px;" role="img"
                    aria-label="Info:">
                    <use xlink:href="#info-fill" />
                </svg>
                {{ session()->get('errorss') }}
            </div>
        @endif
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card wizard-content">
            <div class="card-body" style="background: #dee2e6;">
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Sno</th>
                                <th>Assign Company</th>
                                <th>Head Of Budget Account Code</th>
                                <th>Budget Account Type Code</th>
                                <th>Budget Account Type</th>
                                <th>Created at</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_acc as $key => $row )
                            <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $row->assign_company }}</td>
                                    <td>{{ $row->head_budget_acc_code }} ({{ $row->head_budget_acc }})</td>
                                    <td>{{ $row->budget_acc_type_code }}</td>
                                    <td>{{ $row->budget_acc_type }}</td>
                                    <td>{{ $row->created_at }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td><a href="{{route('budgetaccounttype-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td>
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
