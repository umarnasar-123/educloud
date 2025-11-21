@extends('layout.main')
@section('title','Active Students List')

@section('main')

       <div class="container-fluid" style="background: white;margin-top: -10px;">
           <div class="row page-titles">
               <div class="col-md-5 align-self-center">
                   <h4 class="text-themecolor" style="color: darkgreen;" ><b>Active Students List</b></h4>
               </div>
               <div class="col-md-7 align-self-center text-right">
                   <div class="d-flex justify-content-end align-items-center">
                       <ol class="breadcrumb">
                           <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                           <li class="breadcrumb-item active">Active Students List</li>
                       </ol>
                   </div>
               </div>
           </div>
       </div>
<br>
        <div class="row">
            <div class="col-md-12">

                <div class="card">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive m-t-40">
                            <table>
                                <thead><tr>
                                    <td style="text-align: center;">Total No. of Active Students Count: </td>
                                    <td style="text-align: right;"><strong>{{$totalStudents}}</strong></td>
                                </tr></thead>
                            </table>
                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">

                                <thead>
                                <tr>
{{--                                    <th>S.No</th>--}}
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Student Cell NO</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach ( $data as $key => $val )
                                    <tr>
{{--                                            <td>{{$key}}</td>--}}
                                        <td>{{ $val->student_id }}</td>
                                        <td>{{ $val->student_name }}</td>
                                        <td>{{ $val->student_cell_no }}</td>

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
    <script>
        $(document).ready(function() {
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });




    </script>

@endsection
