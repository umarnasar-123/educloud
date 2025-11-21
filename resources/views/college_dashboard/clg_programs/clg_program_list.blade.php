@extends('layout.main')
@section('title', 'Program list')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('clg_dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                    <a href="{{ route('create_program') }}" class="btn btn-success m-l-15"><i
                            class="fa fa-plus-circle"></i>Add New Program </a>
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">@yield('title')</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6> --}}
            <div class="table-responsive m-t-40">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Program Name</th>
                            <th colspan="2">Operations</th>
                        </tr>
                    </thead>
                    @foreach ($program as $key => $programs)
                        <tbody>

                            <tr>
                                <td>{{ $programs->id }}</td>
                                <td>{{ $programs->name }}</td>
                                <td><a class="btn btn-clr"
                                        href="{{ url('edit_program') }}/{{ $programs->id }} ">Edit</a>&nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-danger"
                                        href="{{ url('delete_program') }}/{{ $programs->id }}">Delete</a>
                                </td>
                            </tr>

                            {{--                    <?php--}}
                                                                                                                                                                                                                        {{--                    $array=[2,3,4,5,7,17,22,24,28,31,32,33];--}}
                                                                                                                                                                                                                        {{--                    $i=1;--}}
                                                                                                                                                                                                                        {{--                    $j=1;--}}
                                                                                                                                                                                                    
                                                                                                                                                                                                                        {{--                    ?> ?> ?> ?> ?> ?> ?> ?> --}}
                            {{--                    @foreach ($policies as $key => $val) --}}
                            {{--                        <?php--}}
                                                                                                                                                                                                    
                                                                                                                                                                                                                        {{--                        if(!in_array($i,$array)){--}}
                                                                                                                                                                                                                        {{--                        ?> ?> ?> ?> ?> ?> ?> ?> --}}

                            {{--                        <tr> --}}
                            {{--                            <td>{{$j}}</td> --}}
                            {{--                            <td>{{$val->doc_name}}</td> --}}
                            {{--                            <td><a href="<?= url('/public/privacy_policy') ?>{{explode('DOC',$val->doc_file_loc)[1]}}" target="_blank">View</a></td> --}}
                            {{--                        </tr> --}}

                            {{--                        <?php--}}
                                                                                                                                                                                                                        {{--                        $j++;--}}
                                                                                                                                                                                                                        {{--                        }--}}
                                                                                                                                                                                                                        {{--                        $i++;--}}
                                                                                                                                                                                                                        {{--                        ?> ?> ?> ?> ?> ?> ?> ?> --}}
                            {{--                    @endforeach --}}
                        </tbody>
                    @endforeach
                </table>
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

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
@endsection
