@extends('layout.main')
@section('title', 'Kybe Teacher Courses')

@section('script')
    <style>
        .custom-card {
    transition: transform 0.3s, box-shadow 0.3s ease-in-out;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2), 0px 6px 12px rgba(0, 0, 0, 0.1);
    border: none;  /* Optional: removes card borders */
}

.custom-card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.3), 0px 16px 32px rgba(0, 0, 0, 0.2);
}

.custom-card.new {
    border-left: 5px solid #f5f6f7;  /* Optional: adds a left border for 'new' cards */
}


    </style>
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">KYBE Teacher Courses </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>

            </div>
        </div>
    </div>
  

    <div class="card">
        <div class="card-body">
            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">



                @if(isset($error))
                <p style="color: red;">{{ $error }}</p>
                <p>{{ $details }}</p>
            @else
                @if(count($courses) > 0)
                <table id="example23" class="display  table table-hover table-bordered" cellspacing="0" width="100%">

                        <thead>
                            <tr>
                                <th>Course ID</th>
                                <th>Course Name</th>
                                <th>Short Name/Offer No</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                                <tr>
                                    <td>{{ $course['id'] }}</td>
                                    <td>{{ $course['fullname'] }}</td>
                                    <td>{{ $course['shortname'] }}</td>
                                    <td style="text-align: center">
                                        {{-- <a target="_blank" class="btn btn-primary btn-md" style="font-size: 14px"
                                            href="{{ route('get-kyob-students-grade-by-course', base64_encode($course['id'])) }}">View Result


                                        </a> --}}
                                        <form action="{{ route('get-kyob-students-grade-by-course', base64_encode($course['id'])) }}" method="GET" target="_blank">
                                            @csrf
                                            <input type="hidden" name="d8d8dd87404e71f86555e5a652cb0b73" value="{{base64_encode(trim($course['shortname']))}}">
                                            <button type="submit" class="btn btn-primary btn-md" style="font-size: 14px">
                                                View Result
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No courses found for this user.</p>
                @endif
            @endif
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

            $('#example23').DataTable({

                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: false,
                paging: false,
                scrollX: true,
                buttons: [

                ]
            });
            $('#top-scroll').on('scroll', function() {
                $('#example_wrapper .dataTables_scrollBody').scrollLeft($(this).scrollLeft());
            });

            // multiple delete option



        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>


@endsection
