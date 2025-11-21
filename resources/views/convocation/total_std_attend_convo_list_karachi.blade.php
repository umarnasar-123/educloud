@extends('layout.main')
@section('title','Convocation Statistics')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 170%;
                pointer-events: auto;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid rgba(0, 0, 0, .2);
                border-radius: 0.3rem;
                outline: 0;
            }
        </style>
    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Convocation Statistics </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Convocation Statistics</a></li>
                    {{--                    <li class="breadcrumb-item active">Patient detail</li>--}}


                </ol>
            </div>
        </div>
    </div>


{{--    <div class="row">--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fest}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Engineering Sciences & Technology</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-info"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fms}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Management Sciences</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-danger"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fem}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Eastern Medicine</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fol}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Law</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--    </div>--}}
{{--    <div class="row">--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fssh}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Social Sciences & Humanities</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-info"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fop}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Pharmacy</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="d-flex no-block">--}}
{{--                        <div class="round align-self-center round-danger"><i class="ti-home"></i></div>--}}
{{--                        <div class="m-l-10 align-self-center">--}}
{{--                            <h3 class="m-b-0">{{$std_convocation_yes_fhms}}</h3>--}}
{{--                            <h5 class="text-muted m-b-0">Faculty of Health & Medical Sciences</h5></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--        <!-- Column -->--}}
{{--        <div class="col-lg-3 col-md-6">--}}
{{--            <a href="{{route('total-std-attend-convo-list-karachi')}}">--}}
{{--                <div class="card">--}}
{{--                    <div class="card-body">--}}
{{--                        <div class="d-flex no-block">--}}
{{--                            <div class="round align-self-center round-success"><i class="ti-home"></i></div>--}}
{{--                            <div class="m-l-10 align-self-center">--}}
{{--                                <h3 class="m-b-0">{{$std_convocation_all}}</h3>--}}
{{--                                <h5 class="text-muted m-b-0">Total Student Attending Convocation Except Islamabad</h5></div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--        <!-- Column -->--}}
{{--    </div>--}}


{{--    <div class="col-lg-12">--}}
{{--        <div class="card">--}}
{{--            <div class="card-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-6 col-md-6 col-sm-12" style="background-color: #69b469b3;">--}}
{{--                        <h3>Student Attending Convocation</h3>--}}
{{--                        <h4 style="font-weight: bolder">{{$std_convocation_yes}}</h4>--}}

{{--                    </div>--}}
{{--                    <div class="col-lg-6 col-md-6 col-sm-12" style="background-color: #e46a76ad;">--}}
{{--                        <h3>Student Not Attending Convocation</h3>--}}
{{--                        <h4 style="font-weight: bolder">{{$std_convocation_no}}</h4>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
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
                                </div>
                            </div>

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                           class="display nowrap table table-hover table-striped table-bordered"
                                           cellspacing="0" width="100%">
                                        <thead>

                                        @if( $errors->first('leave_start') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                    @endif
                                </div>
                            </div>
                            <tr>
                                <th>S.No</th>
                                <th>Student id</th>
                                <th>Reg No</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Convocation ID</th>
                                <th>Project</th>
                                <th>Faculty</th>
                                <th>Program</th>

                            </tr>
                            </thead>

                            <tbody>

                            @foreach( $student_data_only_karachi as $key => $val )
                                <tr>

                                    <td style="font-weight: 500;">{{ ++$key }}</td>
                                    <td style="font-weight: 500;">{{ $val->student_id }}</td>
                                    <td style="font-weight: 500;">{{ $val->reg_no }}</td>
                                    <td style="font-weight: 500;">{{ $val->student_name }}</td>
                                    <td style="font-weight: 500;">{{ $val->father_name }}</td>
                                    <td style="font-weight: 500;">{{ $val->gender }}</td>
                                    <td style="font-weight: 500;">{{ $val->status }}</td>
                                    <td style="font-weight: 500;">{{ isset($val->convocation_id)?$val->convocation_id:'-' }}</td>
                                    <td style="font-weight: 500;">{{ isset($val->project)?$val->project:'-' }}</td>
                                    <td style="font-weight: 500;">{{ isset($val->faculty_short_name)?$val->faculty_short_name:'-' }}</td>
                                    <td style="font-weight: 500;">{{ $val->program_short_name }}</td>
                                </tr>
                            @endforeach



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
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                paging: false,

                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>

    </script>

@endsection
