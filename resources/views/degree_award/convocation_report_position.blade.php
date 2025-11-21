<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Convocation Reports')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Convocation Reports</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('convocation-report')}}">Convocation Reports</a></li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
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
        </div>
    </div>

    <div class="row">





        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <div class="row">
                        <div class="col-md-4">
                            <form action="{{ route('convocation-position-result') }}" id="std_id" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="wfirstName2"> Select Project <span class="danger">*</span> </label>
                                    <select class="custom-select form-control " required  id="search-button" name="project_id">
                                        <option value="">--- Choose ---</option>
                                        @foreach($project as $project)
                                            <option value="{{$project->project_id}}">{{$project->project}}</option>
                                        @endforeach
                                    </select>
                                </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="wfirstName2"> Select Faculty <span class="danger">*</span> </label>
                                <select class="custom-select form-control "  id="search-button" name="faculty_id">
                                    <option value="">--- Choose ---</option>
                                    @foreach($faculties as $faculty)
                                        <option value="{{$faculty->faculty_id}}">{{$faculty->faculty}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Select Convocation Year</label>
                                <select class="custom-select form-control " required name="convo_id">
                                    <option value="">--- Choose ---</option>
                                    @foreach($convocation_year as $convo)
                                        <option value="{{$convo->convocation_id}}">{{$convo->convocation_year}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Select Program</label>
                                <select class="custom-select form-control "  id="sel_user" name="depart_id">
                                    <option value="0">- Select -</option>
                                </select>
                            </div>
                        </div>




                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <center>

                                    <button type="submit" class="form-control btn btn-primary">Submit</button>
                                </center>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <center>

                                    {{--                                    <button type="submit" class="form-control btn btn-primary">Submit</button>--}}
                                    <a href="{{route('convocation-report-postion-pdf')}}" class="form-control btn btn-primary"> Generate PDF </a>
                                </center>
                            </div>
                        </div>
                    </div>
                    </form>
                    <div class="col-md-12">

                        <div class="col-md-12">

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>

                                    <div class="table-responsive m-t-40">
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>
                                            <th>S. No.</th>
                                            <th>Student Id</th>
                                            <th>Student Name</th>
                                            <th>Father Name</th>
                                            <th>Enrollment No</th>
                                            <th>Scroll Status</th>
                                            <th>Program Name</th>
                                            <th>CGPA</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if (count($query_report))
                                                @foreach ( $query_report as $key => $val )
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{$val->student_id}}</td>
                                                        <td>{{$val->student_name}}</td>
                                                        <td>{{$val->father_name  }}</td>
                                                        <td>{{$val->reg_no != null ? $val->reg_no : ' --' }}</td>
                                                        <td>{{$val->scroll_status != null ? $val->scroll_status : ' --'}}</td>
                                                        <td>{{$val->program_name != null ? $val->program_name : ' --'}}</td>
                                                        <td>{{$val->cgpa != null ? $val->cgpa : ' --'}}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <div>
                                                    <h2>No Data Found</h2>
                                                </div>
                                            @endif

                                            </tbody>
                                            <tfoot>
                                            <tr>
                                                <th>S. No.</th>
                                                <th>Student Id</th>
                                                <th>Student Name</th>
                                                <th>Father Name</th>
                                                <th>Enrollment No</th>
                                                <th>Scroll Status</th>
                                                <th>Program Name</th>
                                                <th>CGPA</th>
                                            </tr>
                                            </tfoot>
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


            <!-- start - This is for export functionality only -->
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
            <!-- end - This is for export functionality only -->
            <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
            <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
            <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
            <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
            <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
            <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


            <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
            <script>
                const d = new Date();
                let text = d.toString();
                document.getElementById("date_text").innerHTML = text;


            </script>


            <script>

                $(document).on('change', '#search-button', function () {
                    $.ajax({
                        type: "POST",
                        url: '{{route("getprogramss")}}',
                        data: $('#std_id').serialize(),
                        success: function (response) {
                            var html = '';
                            // console.log(html);
                            // console.log(response.data.data.emp_id);
                            $("#sel_user").empty();
                            $("#sel_user").append("<option value='0'>- select -</option>");
                            $.each(response.response.data, function (i, v) {
                                console.log(v.program_id);
                                console.log(html);
                                $("#sel_user").append("<option value='"+v.program_id+"'>"+v.program_name+"</option>");
                            })
                        }
                    });
                });


            </script>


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
