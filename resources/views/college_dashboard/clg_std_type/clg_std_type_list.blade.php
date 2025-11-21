@extends('layout.main')
@section('title','Student Types')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Types</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('clg_dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Student Types</li>
                    <a href="{{route('clg_std_type_create')}}" class="btn btn-success m-l-15"><i class="fa fa-plus-circle"></i>Add New Program </a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Fee List</h4>
            <div class="table-responsive m-t-40">
                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Program Name</th>
                        <th>Discounted Percentages</th>
                        <th colspan="2" >Operations</th>
                    </tr>
                    </thead>
                    @foreach($std_types as $key => $std_type)
                    <tbody>
                    <tr>
                        <td>{{ $std_type->id }}</td>
                        <td>{{ $std_type->name }}</td>
                        <td>{{ $std_type->percentage }}</td>
                        <td ><a href="{{url('clg_edit_std_type')}}/{{$std_type->id}} ">edit</a>&nbsp;&nbsp;&nbsp;
                            <a href="{{url('delete_program')}}/{{$std_type->id}}">delete</a></td>
                    </tr>

                    </tbody>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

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
            // Setup - add a text input to each footer cell
            $('#example23 tfoot th').each(function () {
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
                initComplete: function () {
                    // Apply the search
                    this.api()
                        .columns()
                        .every(function () {
                            var that = this;

                            $('input', this.footer()).on('keyup change clear', function () {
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
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


    </script>
@endsection
