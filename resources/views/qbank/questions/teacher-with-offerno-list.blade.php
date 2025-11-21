@extends('layout.main')
@section('title','Offer No List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Teacher Offer No Courses
            </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Teacher Offer No Courses</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="background: white;">
            <h2>
                Teacher Offer No Courses
            </h2>
            <hr>
            <h4 style="color: #800000;font-weight: 500;">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime mollitia,
molestiae quas vel sint commodi repudiandae consequuntur voluptatum laborum
numquam blanditiis harum quisquam eius sed odit fugiat iusto fuga praesentium
optio, eaque rerum! Provident similique accusantium nemo autem. Veritatis
obcaecati tenetur iure eius earum ut molestias architecto voluptate aliquam
nihil, eveniet aliquid culpa officia aut! Impedit sit sunt quaera
            </h4>
            <hr>
            <br>
            <div class="table-responsive">
                <table id="example23"
                       class="table color-bordered-table success-bordered-table display nowrap table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Faculty</th>
                        <th>Program</th>
                        <th>Course Name</th>
                        <th>Offer No</th>
                        <th>Upload</th>

                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($offer_no_get as $key => $item)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$item->faculty_short_name}}</td>
                            <td>{{$item->program_short_name}}</td>
                            <td>{{$item->course_title}}</td>
                            <td>{{$item->offer_no}}</td>
                            <td>
                                <a class="btn btn-warning btn-sm" target="_blank" href="{{route('qbank_offerno_list_create', base64_encode($item->offer_no))}}">Q-Upload</a>
                                {{-- <a class="btn btn-primary btn-sm" href="{{route('modules-edit', $item->id)}}">Q-Upload</a> --}}
                            </td>
                            <td>
                                <a class="btn btn-info btn-sm" target="_blank" href="">Q-List</a>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>


            <!-- start - This is for export functionality only -->
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>--}}
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
