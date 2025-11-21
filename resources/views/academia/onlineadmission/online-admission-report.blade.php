@extends('layout.main')
@section('title','Actual Admission Report')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <style>
        body {
            zoom: 70%!important;
        }
        .wrapper1, .wrapper2 { width: 100%; overflow-x: scroll; overflow-y: hidden; }
        .wrapper1 { height: 20px; }
        .div1 { height: 20px; }
        .div2 { overflow: auto; }
    </style>
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Actual Admission Report</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Courses List</li>
{{--                        <a href="{{route('courses-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Course</a>--}}
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="card">
        <div class="card-body">
            <form action="{{route('actual-admission-report')}}" method="GET">
                <div class="row justify-content-center align-items-center">
                    <div class="col-md-3">
                        <label for="date">From:</label>
                        <input type="date" id="date" name="from_date" class="form-control" value="{{isset($_GET['from_date']) && $_GET['from_date'] ? $_GET['from_date'] : ''}}" required>
                    </div>
                    <div class="col-md-3">
                        <label for="date">To:</label>
                        <input type="date" id="date" name="to_date" class="form-control" value="{{isset($_GET['to_date']) && $_GET['to_date'] ? $_GET['to_date'] : ''}}" required>
                    </div>
                    <div class="col-md-3">
                        <label for="offer_type">Offer Type</label>
                        <select id="offer_type" name="offer_type" class="form-control select2"  required>
                            <option value="" selected disabled>Select Offer Type</option>
                            <option value="Spring" {{isset($_GET['offer_type']) && $_GET['offer_type'] == 'Spring' ? 'selected' : ''}}>Spring</option>
                            <option value="Fall" {{isset($_GET['offer_type']) && $_GET['offer_type'] == 'Fall' ? 'selected' : ''}}>Fall</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">

        </div>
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
                        <h4 class="card-title heading-blue">Actual Admissions report</h4>
                    </td>
                </tr>
                </tbody>
            </table>

            <div class="wrapper2">
                <div class="div2">
                    <!-- Content Here -->
                    @if(isset($data) && $data)
                    <div class="table-responsive" id="faculty_wise">
                        <table id="requests-table"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead class="bg-dark">
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Phone Number</th>
                                <th>Father Name</th>
                                <th>Project</th>
                                <th>Faculty</th>
                                <th>Program</th>
                                <th>Admission Date</th>
                                <th>Offer Type</th>
                                <th>Status</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Fee Status</th>
                                {{--                                <th>Delete</th>--}}
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $key => $item)
                                @php
                                    $item->cr == null ? $status = 'UnPaid' : $status ='Paid';
                                @endphp
                                <tr>
                                    <td>{{$item->student_id}}</td>
                                    <td>{{$item->student_name}}</td>
                                    <td>{{$item->student_cell_no}}</td>
                                    <td>{{$item->father_name}}</td>
                                    <td>{{$item->project}}</td>
                                    <td>{{$item->faculty}}</td>
                                    <td>{{$item->program}}</td>
                                    <td>{{$item->admission_date}}</td>
                                    <td>{{$item->class_offer_type}}</td>
                                    <td>{{$item->status}}</td>
                                    <td>{{$item->dr}}</td>
                                    <td>{{$item->cr}}</td>
                                    <td>{{$status}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                    @endif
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
    <!-- end - This is for export functionality only -->
    <script>
        $(document).ready(function() {

            $('#requests-table').DataTable({

                ordering: false,
                dom: 'Bfrtip',

                buttons: [
                    'csv', 'excel'
                ],

                initComplete: function() {

                    let myArray = ["Student ID", "Student Name","Phone Number", "Father Name","Project",'Faculty', "Program","Admission Date",'Offer Type', "Status", "Debit Fee", "Credit Fee", "Fee Status"];
                    let lastIndex = -1;
                    this.api().columns().every(function(index) {
                        // console.log(index)

                        if(myArray[index] == 'Action') {
                            return;
                        }
                        function removeBrTags(inputText) {
                            return inputText.replace(/<br>/g, '');
                        }
                        let column = this;
                        let select = $('<select class="select2"><option value="">'+myArray[index]+'</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {

                                let val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                var cleanedText = removeBrTags(val);

                                console.log(val)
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
