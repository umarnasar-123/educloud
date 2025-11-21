<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Employees Leave Related Reports')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Employees Leave Related Reports</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('emp-leave-report')}}">Employees Leave Related Reports</a></li>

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
                <div class="col-md-3">
                <form action="{{ route('searchreport') }}" id="std_id" method="post" enctype="multipart/form-data">
                    @csrf
                                     <div class="form-group">
                                         <label for="wfirstName2"> Select Project <span class="danger">*</span> </label>
                                         <select class="custom-select form-control " required  id="search-button" name="departs_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach($project as $project)
                                            <option value="{{$project->project}}">{{$project->project}}</option>
                                            @endforeach
                                        </select>
                                     </div>
                                 </div>
                                <div class="col-md-3">
                                     <div class="form-group">
                                         <label for="wfirstName2"> Select Faculty <span class="danger">*</span> </label>
                                         <select class="custom-select form-control " required  id="search-button" name="faculty_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach($faculties as $faculty)
                                            <option value="{{$faculty->faculty_id}}">{{$faculty->faculty}}</option>
                                            @endforeach
                                        </select>
                                     </div>
                                 </div>
                                 <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Select Department</label>
                                    <select class="custom-select form-control " required  id="sel_user" name="depart_id">
                                    <option value="0">- Select -</option>
                                        </select>
                                </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="">
                                </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">end Date</label>
                                    <input type="date" class="form-control" name="end_date" id="">
                                </div>
                                </div>
                                <div class="col-md-3" style="margin-top: 30px;">
                                <button type="submit" class="form-control btn btn-primary">Submit</button>
                                </div>
</form>

                                 </div>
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
                            <th>Emp Id</th>
                            <th>Emp Name</th>
                            <th>Leave From Date</th>
                            <th>Leave To Date</th>
                            <th>Casual Leave</th>
                            <th>Earned Leave</th>
                            <th>Official Duty Leave</th>
                            <th>Leave Without Pay</th>
                            <th>Remarks</th>
                            <th>Leave Status</th>

                        </tr>
                        </thead>
                        <tbody>
                        @if (count($query_report))
                        @foreach ( $query_report as $key => $val )
                            <tr>
                            <td>{{$val->emp_id}}</td>
                            <td>{{$val->emp_name}}</td>
                            <td>{{$val->leave_from_date}}</td>
                            <td>{{$val->leave_to_date}}</td>
                            <td>{{$val->casual_leave != null ? $val->casual_leave : ' --' }}</td>
                            <td>{{$val->earned_leave != null ? $val->earned_leave : ' --' }}</td>
                            <td>{{$val->official_duty_leave != null ? $val->official_duty_leave : ' --'}}</td>
                            <td>{{$val->leave_without_pay != null ? $val->leave_without_pay : ' --' }}</td>
                            <td>{{$val->remarks}}</td>
                            <td>{{$val->leave_status}}</td>
                            </tr>
                            @endforeach
                            @else
    <div>
        <h2>No attendance record found</h2>
    </div>
                            @endif

                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Emp Id</th>
                            <th>Emp Name</th>
                            <th>Leave From Date</th>
                            <th>Leave To Date</th>
                            <th>Casual Leave</th>
                            <th>Earned Leave</th>
                            <th>Official Duty Leave</th>
                            <th>Leave Without Pay</th>
                            <th>Remarks</th>
                            <th>Leave Status</th>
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
                url: '{{route("getfaculty")}}',
                data: $('#std_id').serialize(),
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#sel_user").empty();
                        $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.department_id);
                        console.log(html);
                        $("#sel_user").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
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
