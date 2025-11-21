<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Employee Default Timings')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Employee Default Timings</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

<li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
<li class="breadcrumb-item"><a href="{{route('emp-default-timing')}}">Employee Default Timings</a></li>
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

            <div class="card">
            <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Project</th>
                                <th>Project Short Name</th>
                                <th>Regular Employees</th>
                                <th>Visiting Employees</th>
                                <th>Active Students</th>
                                <th>Logo</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $projects as $key => $val )
                            <tr>
                            <td>{{$val->project_id}}</td>
                            <td>{{$val->project_name}}</td>
                            <td>{{$val->project_short_name}}</td>
                            <td>{{$val->active_employees}}</td>
                            <td>{{$val->visiting_employees}}</td>
                            <td>{{$val->active_students}}</td>
                            <td>Null</td>
                            <td>edit</td>
                            </tr>
                            @endforeach

                            </tbody>
                            <tfoot>
                            <tr>
                                <th>ID</th>
                                <th>Project</th>
                                <th>Project Short Name</th>
                                <th>Regular Employees</th>
                                <th>Visiting Employees</th>
                                <th>Active Students</th>
                                <th>Logo</th>
                                <th>Action</th>
                            </tr>
                            </tfoot>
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

    // ******************************Student Name And Type****************************************************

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
                    $.each(response.response.data, function (i, v) {
                        console.log(v.emp_name);
                        console.log(html);
                        //{{--html+= '<a href="{{route('all-notification')}}">';--}}
                        // html+= '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        // html+= ' <div class="mail-contnet">';
                        // html+= ' <h5>'+v.emp_name+'</h5> <span class="">'+v.emp_name+'</span>  </div></a>';
                        // html += '<input type="text" class="form-control"  required id="std_type" name="std_type" value="' + v.std_type + '"  placeholder="Employe ID"></row>';
                        // html += '<input type="text" class="form-control"  required id="name" name="name" value="' + v.name + '" placeholder="Employe Name">';
                        // html += '<option value="'+v.emp_id+'" name="nameees">"'+v.emp_name+'"</option>'
                        // $('#search-buttons').get(0).options[$('#search-buttons').get(0).options.length] = new Option(item[v].emp_name, item[v].emp_id);
                        $("#sel_user").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");
                        // $('#nameee').val(v.emp_name);
                        // $('#nameees').val(v.emp_name);
                    })

                    // $('.nameees').html(html);
                }
            });
        });


    </script>
    // **********************************************************************************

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
