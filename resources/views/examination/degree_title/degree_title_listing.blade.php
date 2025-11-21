@extends('layout.main')
@section('title','Degree Title Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Degree Title Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Degree Title Listing</li>
                </ol>
                <a href="{{ route('add-degree-title') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Add Degree Title</a>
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
                                <th>Sno</th>
                                <th>Degree Title</th>
                                <th>Faculty</th>
                                <th>Academic Council No</th>
                                <th>Approval Date</th>
                                <th>Agenda Item No</th>
                                <th>Program Start Date</th>
                                <th>Program End Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tfoot>
                            <tr>
                                <th>Sno</th>
                                <th>Degree Title</th>
                                <th>Faculty</th>
                                <th>Academic Council No</th>
                                <th>Approval Date</th>
                                <th>Agenda Item No</th>
                                <th>Program Start Date</th>
                                <th>Program End Date</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>

                        <tbody>

                            @php $i = 1; @endphp
                            @foreach($degree as $row)
                                <tr>
                                    <td>{{$i}}</td>
                                    <td>{{$row->degree_title}}</td>
                                    <td>@if( !empty($row->faculty_id) )  {{$row->faculty}} @endif</td>
                                    <td>{{$row->academic_council_no}}</td>
                                    <td>{{date('d-M-y',strtotime($row->approval_date))}}</td>
                                    <td>{{$row->agenda_item_no}}</td>
                                    <td>{{$row->program_start}}</td>
                                    <td>{{$row->program_end}}</td>
                                    <td><a href="{{url('/edit/degree/title/'.base64_encode($row->id))}}" class="btn waves-effect waves-light btn-outline-dark">Edit</a></td>
                                </tr>
                                @php $i++; @endphp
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
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });


            $('#example23').DataTable({
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                initComplete: function() {
                    this.api().columns([2]).every(function() {
                        var column = this;
                        var select = $('<select><option value=""></option></select>')
                            .appendTo($(column.footer()).empty())
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>');
                        });
                    });

                    /*this.api().columns([3]).every(function() {
                        var that = this;
                        var input = $('<input type="text" placeholder="Search" />')
                            .appendTo($(this.footer()).empty())

                            .on('keyup change', function() {
                                if (that.search() !== this.value) {
                                    that
                                        .search(this.value)
                                        .draw();
                                }
                            });
                    });*/
                }
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
