@extends('layout.main')
@section('title','Courses List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <style>
        body {
            zoom: 80%;
        }
        .wrapper1, .wrapper2 { width: 100%; overflow-x: scroll; overflow-y: hidden; }
        .wrapper1 { height: 20px; }
        .div1 { height: 20px; }
        .div2 { overflow: auto; }
        .dtb-collection-closeable{
            left: 0px !important
        }
        div.dt-button-collection {
    position: absolute;
    top: 0;
    left: 0;
    width: 200px;
    margin-top: 3px;
    margin-bottom: 3px;
    padding: 0.75em 0;
    border: 1px solid rgba(0, 0, 0, 0.4);
    background-color: white;
    overflow: hidden;
    z-index: 2002;
    border-radius: 5px;
    box-shadow: 3px 4px 10px 1px rgba(0, 0, 0, 0.3);
    box-sizing: border-box;
}
    </style>
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Courses List</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Courses List</li>
                        <a href="{{route('courses-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Course</a>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="card">

        <div class="card-body">
{{--            <ol style="text-justify: auto;font-weight: 600;color: #800000">--}}
{{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li>--}}
{{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li>--}}
{{--            </ol>--}}
{{--            <h4 class="card-title">Courses List</h4>--}}
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tbody>
                <tr>
                    <td>
                        <h4 class="card-title heading-blue">Courses</h4>
                    </td>
                </tr>
                </tbody>
            </table>

            <div class="wrapper2">
                <div class="div2">
                    <!-- Content Here -->
                    <div class="table-responsive" id="faculty_wise">
                        <table id="requests-table"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead class="bg-dark">
                            <tr>
                                <!-- <th>S.No</th> -->
                                <th>CID</th>
                                <th>CCode</th>
                                <th>Course Title</th>
                                <th>Credit Hrs</th>
                                <th>Contact Hrs</th>
                                <th>Total Marks</th>
                                <th>Faculty</th>
                                <th>Prerequisite</th>
                                <th>Action</th>
{{--                                <th>Delete</th>--}}
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($course as $key => $val)
                                <tr>
                                    <!-- <td>{{++$key}}</td> -->
                                    <td>{{$val->course_id}}</td>
                                    <td>{{$val->course_code}}</td>
                                    <td>{{$val->course_title}}</td>
                                    <td>{{$val->credit_hrs}}</td>
                                    <td>{{$val->contact_hrs}}</td>
                                    <td>{{$val->total_marks}}</td>
                                    <td>{{$val->faculty}}</td>
                                    <td>{{$val->prereq_id}}</td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="{{route('courses-edit', $val->course_id)}}">Edit</a>
                                    </td>
{{--                                    <td>--}}
{{--                                        <a onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm" href="{{route('courses-delete', $val->course_id)}}">Delete</a>--}}
{{--                                    </td>--}}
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

    <style>
        .select2-selection__rendered {
            font-size: 12px;
        }
        td {
            font-weight: 400;
        }
    </style>
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>

    <!-- Include DataTables SearchPanes CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
<script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <!-- end - This is for export functionality only -->

    <!-- Your DataTable ini tialization script with SearchPanes -->
    <script>
        $(document).ready(function() {
            $('#requests-table').DataTable({
                ordering: false,
                dom: 'QBlfrtip',
        buttons: [
                {
                    extend: 'colvis',
                    collectionLayout: 'dt-button-collection fixed columns',
                    collectionTitle: 'Column visibility control'
                }
            ],

                language: {
            searchBuilder: {
                title: {
                    0: 'Filter',
                    _: 'Filter (%d)'
                }
            },
            // dom: 'Bfrtip',
        },
        columnDefs: [{
            // searchBuilderTitle: 'Job',
            // targets: [1]
        }],

                initComplete: function() {
                    let myArray = ["CID", "CCode", "Course Title", "Cr Hrs", 'Contact Hrs', "Total Marks", "Faculty", 'Prerequisite', "Action"];
                    let lastIndex = -1;
                    this.api().columns().every(function(index) {
                        if (myArray[index] == 'Action') {
                            return;
                        }
                        function removeBrTags(inputText) {
                            return inputText.replace(/<br>/g, '');
                        }
                        let column = this;
                        let select = $('<select class="select2"><option value="">' + myArray[index] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                var cleanedText = removeBrTags(val);
                                column
                                    .search(cleanedText ? '^' + cleanedText + '$' : '', true, false)
                                    .draw();
                            });
                        $('.select2').select2({width: '100%'});
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>')
                        });
                    });
                }
            });
        });
    </script>
@endsection
