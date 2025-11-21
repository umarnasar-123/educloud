@extends('layout.main')
@section('title','Admission Department Wise')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Admission Department Wise</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Admission Department Wise</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">

                    <div class="form-group">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive m-t-40">
                                            <table id="config-table"   class="display nowrap table table-hover table-striped table-bordered"
                                                   cellspacing="0" width="100%">
                                                <thead>
{{--                                                <tr>--}}
{{--                                                    <th colspan="">--}}
{{--                                                        <span><Strong>Year: </Strong> {{isset($_GET['search']['to']['to_year']) ? $_GET['search']['to']['to_year'] : ''}} -- <strong>Offer Type: </strong> {{isset($_GET['search']['to']['to_session']) ? $_GET['search']['to']['to_session'] : ''}}</span>--}}
{{--                                                    </th>--}}
{{--                                                </tr>--}}
                                                <tr>
                                                    <th>S No</th>
                                                    <th>Department ID</th>
                                                    <th>Department Name</th>
                                                    <th>Admission</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if(isset($data) && $data)
                                                    @foreach($data as $key=>$item)
                                                        <tr>
                                                            <td>{{++$key}}</td>
                                                            <td>{{$item->department_id}}</td>
                                                            <td>{{$item->department_name}}</td>
                                                            <td>{{$item->count}}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
{{--                                                <tr>--}}
{{--                                                    <td></td>--}}
{{--                                                    <td></td>--}}
{{--                                                    <td></td>--}}
{{--                                                    <td>4</td>--}}
{{--                                                </tr>--}}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- // Basic example section end -->

@endsection

@section('script')

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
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

            $('#config-table').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                // "paging":   false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


        });



    </script>



@endsection

