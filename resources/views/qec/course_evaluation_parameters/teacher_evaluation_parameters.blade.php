@extends('layout.main')
@section('title','Student Teacher Evaluation Parameters')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Teacher Evaluation Parameters</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                </ol>
                <a href="{{ route('add-teacher-evaluation-parameters') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        <div class="card">
            <code class="mt-3 ml-3">
                <p>This page is used to define teacher evaluation parameters that will be fetched to student for each teacher evaluation.</p>
            </code>
            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-3">
                    <table id=""
                        class="display table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Sno</th>
                                <th>Parameter</th>
                                <th>ParameterType</th>
                                <th>A</th>
                                <th>B</th>
                                <th>C</th>
                                <th>D</th>
                                <th>E</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $category = DB::table('std_teacher_eva_parameters')->select('category')->groupBy('category')->get();
                        ?>
                        @foreach( $category as $key => $val )
                            <tr style="background: #00c292; color: #fff; font-weight: 600">
                                <td colspan="9">{{$val->category}}</td>
                            </tr>

                            <?php
                            $query = DB::select("select ROWIDTOCHAR(ROWID) as id,parameter_id,parameter_sno,parameter,
                                                null as edit_link,
                                                type,
                                                category,
                                                category_sno,
                                                answer_1 as A,
                                                answer_2 as B,
                                                answer_3 as C,
                                                answer_4 as D,
                                                answer_5 as E
                                                from std_teacher_eva_parameters a
                                                where category = '$val->category'
                                                order by category_sno,parameter_sno
                                        ");
                            ?>
                            @foreach( $query as $key => $value )
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$value->parameter}}</td>
                                    <td>{{$value->type}}</td>
                                    <td>{{$value->a}}</td>
                                    <td>{{$value->b}}</td>
                                    <td>{{$value->c}}</td>
                                    <td>{{$value->d}}</td>
                                    <td>{{$value->e}}</td>
                                    <td><a href="{{ url('/edit/teacher/evaluation/parameters/'.base64_encode($value->id)) }}" class="btn btn-warning btn-sm">Edit</a> </td>
                                </tr>
                            @endforeach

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
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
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
