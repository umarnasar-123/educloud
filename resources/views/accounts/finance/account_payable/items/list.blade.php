@extends('layout.finance_main')
@section('title','Items List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Items List</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('items-list')}}">Items Listing </a></li>
            </ol>
            <a href="{{ route('items-create') }}" class="btn btn-success  d-lg-block m-l-15">
                <i class="fa fa-plus-circle"></i> Create Items</a>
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
                            <th>SNO</th>
                            <th>Items Code</th>
                            <th>Items</th>
                            <th>Assign Company</th>
                            <th>Sub Gl Account</th>
                            <th>Head Of Items</th>
                            <th>Head Of Items Type</th>
                            <th>Group Of Items</th>
                            <th>UoM</th>

                            <th>Open Qty</th>
                            <th>Total Qty</th>
                            <th>Created at</th>
                            <th>Inventory Status</th>
                            <th>Petty cash Status</th>
                            <th>FA Status</th>

                            <th>Item Status</th>
                            <th>Edit</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $row )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->item_code}}</td>
                                <td>{{$row->item}}</td>
                                <td>{{$row->assign_company}}</td>
                                <td>{{$row->sub_gl_acc_code}} ({{$row->sub_gl_acc}})</td>
                                <td>{{$row->head_of_item_code}} ({{$row->head_of_item}})</td>
                                <td>{{$row->head_of_item_type_code}} ({{$row->head_of_item_type}})</td>
                                <td>{{$row->group_of_item_code}} ({{$row->group_of_item}})</td>
                                
                                <td>{{$row->measurement_of_unit_code}}</td>
                                <td>{{$row->open_qty}}</td>

                                <td>{{$row->qty}}</td>
                                <td>{{$row->created_at}}</td>
                                <td>{{$row->inventory_flag == 'Y' ?'Active':'Inactive'}}</td>
                                <td>{{$row->pcv_flag == 'Y' ?'Active':'Inactive'}}</td>
                                <td>{{$row->manual_fa_flag == 'Y' ?'Active':'Inactive'}}</td>
                                <td>{{ $row->status }}</td>
                                <td><a href="{{ route('items-edit') }}?id={{ $row->item_code }}" class="btn btn-primary">Edit</a></td>
                                {{-- <td><a href="{{route('items-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> --}}
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
<!-- end - This is for export functionality only -->

<script>
$(document).ready(function () {
    $('#example23').DataTable({
        ordering: true,
        searching: true, // Enables the search box
        dom: 'Bfrtip', // Added 'B' for Buttons
        buttons: [
            {
                extend: 'copy',
                text: 'Copy',
                titleAttr: 'Copy to Clipboard',
                className: 'btn btn-primary'
            },
            {
                extend: 'csv',
                text: 'CSV',
                titleAttr: 'Export to CSV',
                className: 'btn btn-success'
            },
            {
                extend: 'excel',
                text: 'Excel',
                titleAttr: 'Export to Excel',
                className: 'btn btn-info'
            },
            {
                extend: 'pdf',
                text: 'PDF',
                titleAttr: 'Export to PDF',
                className: 'btn btn-danger',
                orientation: 'landscape',
                pageSize: 'A4',
                customize: function (doc) {
                    doc.content[1].table.widths = '*'.repeat(doc.content[1].table.body[0].length).split('');
                }
            },
            {
                extend: 'print',
                text: 'Print',
                titleAttr: 'Print Table',
                className: 'btn btn-warning'
            }
        ],
        language: {
            search: "Search Table:", // Customize search box label
            searchBuilder: {
                title: {
                    0: 'Filter',
                    _: 'Filter (%d)'
                }
            }
        },
        initComplete: function () {
            // Define header labels for dropdowns
            let headerLabels = [
                "SNO", "Items Code", "Items", "Assign Company", "Sub Gl Account",
                "Head Of Items", "Head Of Items Type", "Group Of Items", "UoM",
                "Open Qty", "Total Qty", "Created at", "Inventory Status",
                "Petty Cash Status", "FA Status", "Item Status", "Edit"
            ];

            // Initialize custom dropdown filters
            this.api().columns().every(function (index) {
                if (index === 16) {
                    // Skip "Edit" column for filtering
                    return;
                }

                let column = this;
                let select = $('<select class="select2"><option value="">' + headerLabels[index] + '</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function () {
                        let val = $.fn.dataTable.util.escapeRegex($(this).val());
                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                    });

                // Populate dropdown options dynamically
                column.data().unique().sort().each(function (d) {
                    select.append('<option value="' + d + '">' + d + '</option>');
                });

                // Apply Select2 for better styling
                $('.select2').select2({
                    width: '100%'
                });
            });
        }
    });
});

</script>
@endsection
