@extends('layout.main')
@section('title','Hr Policies')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Fee Heads </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('clg_dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Fee Heads</li>
                    <a href="{{route('clg_create_fee')}}" class="btn btn-success m-l-15"><i class="fa fa-plus-circle"></i>Add New Head </a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Fee Heads</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th> Name</th>
                        <th>Class </th>
                        <th> Program Name</th>
                        <th> Amount</th>
                        <th>Year</th>
{{--                        <th colspan="2" >Operations</th>--}}


                    </tr>
                    </thead>
                    @foreach($clg_fees as $key => $clg_fee)
                    <tbody>

                    <tr>
                        <td>{{ $clg_fee->id }}</td>
                        <td>{{ $clg_fee->name }}</td>
                        <td>{{ $clg_fee->class == '1' ? 'First Year' : 'Second Year' }}</td>
                        <td>
                            @if($clg_fee->program_id=='1')
                                <button class='btn btn-success'>Pre-Engineering</button>
                            @elseif($clg_fee->program_id=='2')
                                <button class="btn btn-primary">Pre-Medical</button>
                            @elseif($clg_fee->program_id=='3')
                                <button class="btn btn-primary">Computer</button>
                            @else
                                <button class="btn btn-warning">Commerce</button>
                            @endif
                        </td>
                        <td>{{ $clg_fee->amount }}</td>
                        <td>{{ $clg_fee->year }}</td>
{{--                        <td ><a href="{{url('clg_edit_fee_structure')}}/{{$clg_fee->id}} ">edit</a>&nbsp;&nbsp;&nbsp;--}}
{{--                            <a href="{{url('delete_program')}}/{{$clg_fee->id}}">delete</a></td>--}}
                    </tr>

                    {{--                    <?php--}}
                    {{--                    $array=[2,3,4,5,7,17,22,24,28,31,32,33];--}}
                    {{--                    $i=1;--}}
                    {{--                    $j=1;--}}

                    {{--                    ?>--}}
                    {{--                    @foreach($policies as $key => $val)--}}
                    {{--                        <?php--}}

                    {{--                        if(!in_array($i,$array)){--}}
                    {{--                        ?>--}}

                    {{--                        <tr>--}}
                    {{--                            <td>{{$j}}</td>--}}
                    {{--                            <td>{{$val->doc_name}}</td>--}}
                    {{--                            <td><a href="<?=url('/public/privacy_policy')?>{{explode('DOC',$val->doc_file_loc)[1]}}" target="_blank">View</a></td>--}}
                    {{--                        </tr>--}}

                    {{--                        <?php--}}
                    {{--                        $j++;--}}
                    {{--                        }--}}
                    {{--                        $i++;--}}
                    {{--                        ?>--}}
                    {{--                    @endforeach--}}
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

