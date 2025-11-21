@extends('layout.main')
@section('title','Student ID Card')

@section('main')
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" rel="stylesheet">
    <link href=" https://cdn.datatables.net/fixedcolumns/5.0.4/css/fixedColumns.dataTables.css" rel="stylesheet">
    <style>



        /*.t-Region-title {*/
        /*    font-size: inherit;*/
        /*    line-height: inherit;*/
        /*    font-weight: inherit;*/
        /*    font-size: 17px !important;*/
        /*}*/
        /*.heading-blue {*/
        /*    margin-bottom: 0.5rem;*/
        /*    font-weight: 300;*/
        /*    color: inherit;*/
        /*}*/


        /* Ensure that the demo table scrolls */
        th, td { white-space: nowrap; }
        /*div.dataTables_wrapper {*/
        /*    width: 800px;*/
        /*    margin: 0 auto;*/
        /*}*/

        th input {
            width: 90%;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Student ID Card</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

{{--            <div class="card">--}}
{{--                <div class="card-body p-b-0">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-6">--}}
{{--                            <h4 class="text-themecolor heading-blue">Student ID Card</h4>--}}
{{--                            <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to issue student a card and keep card issuing history.</span>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-6">--}}
{{--                            <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">--}}
{{--                                <button id="submitBtn" type="submit" class="btn btn-success mr-2"><i class="fa fa-plus-circle"></i> Create</button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- Tab panes -->--}}
{{--                    <div class="tab-content">--}}
{{--                        <div class="tab-pane active"  role="tabpanel">--}}
{{--                            <div class="p-20">--}}
{{--                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('student-issuingcard-store')}}">--}}
{{--                                    @csrf--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-md-4" >--}}
{{--                                            <div class="form-group" id="">--}}
{{--                                                <label>Search Student</label>--}}
{{--                                                <div class="input-group mb-3">--}}
{{--                                                    <input type="text" class="form-control" id="search_student" name="search_student">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col-md-6" >--}}
{{--                                            <div class="form-group" id="">--}}
{{--                                                <label>Valid Upto Date</label>--}}
{{--                                                <div class="input-group mb-3">--}}
{{--                                                    <input type="date" class="form-control" name="valid_upto">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div> <!-- Row -->--}}

{{--                                    --}}{{-- <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">--}}
{{--                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Apply Changes</button>--}}
{{--                                    </div> --}}

{{--                                </form>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}

            <div class="card">
                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <h2 class="text-themecolor t-Region-title">Already Issued Card History</h2>

{{--                            <tr>--}}
{{--                                <th>S.No</th>--}}
{{--                                <th>Student ID</th>--}}
{{--                                <th>Class Code ID</th>--}}
{{--                                <th>Student Name</th>--}}
{{--                                <th>Father Name</th>--}}
{{--                                <th>Admission Date</th>--}}
{{--                                <th>Student Cell No</th>--}}
{{--                                <th>Card Dup Status</th>--}}
{{--                                <th>Card Issued Status</th>--}}
{{--                                <th>RFID</th>--}}
{{--                            </tr>--}}


                    <div class="table-responsive">
                        <table id="requests-table" class="table display table-bordered table-striped no-wrap">
                            <thead class="thead-dark">
                            <tr>
                                <th>Student ID</th>
                                <th>Class Code ID</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Admission Date</th>
                                <th>Student Cell No</th>
                                <th>Card Dup Status</th>
                                <th>Card Issued Status</th>
                                <th>RFID</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($card as $item)
<tr>
                            <td>{{$item->student_id}}</td>
                            <td>{{$item->class_code_id}}</td>
                            <td>{{$item->student_name}}</td>
                            <td>{{$item->father_name}}</td>
                            <td>{{$item->admission_date}}</td>
                            <td>{{$item->student_cell_no}}</td>
                            <td>{{$item->card_dup_status}}</td>
                            <td>{{$item->card_issued_status}}</td>
                            <td>{{$item->rfid}}</td>
</tr>
                            @endforeach
{{--                            @foreach($batches as $item)--}}
{{--                                <tr>--}}
{{--                                    <td>{{$item->class_code_id}}</td>--}}
{{--                                    <td>{{$item->class_code}}</td>--}}
{{--                                    <td>{{$item->program_short_name}}</td>--}}
{{--                                    <td> {{$item->semester_name}}</td>--}}
{{--                                    <td>{{$item->credit_hrs}}</td>--}}
{{--                                    <td>{{$item->project_short_name}}</td>--}}
{{--                                    <td>{{$item->faculty_short_name}}</td>--}}
{{--                                    <td>{{$item->year}}</td>--}}
{{--                                    <td>{{$item->sessions}}</td>--}}
{{--                                    <td>{{$item->program_type}}</td>--}}
{{--                                    <td>{{$item->class_status}}</td>--}}
{{--                                    <td>{{$item->batch_credit_hrs}}</td>--}}
{{--                                    <td>--}}
{{--                                        <a href="{{ route('batch-definition-edit', ['c_c_id' => $item->class_code_id, 'faculty' => $item->faculty_short_name]) }}" class="btn btn-primary">Edit</a>--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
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
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<!-- Include DataTables SearchPanes CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js">
</script>
<script type="text/javascript" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
</script>
<!-- Clock Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

<!-- Date Picker Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<!-- Date range Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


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
<script>
    $(document).ready(function() {
        var table= $('#requests-table').DataTable({
            ordering: false,
            dom: 'QBlfrtip' ,
            orderCellsTop: false,
            buttons: [
                {
                    extend: 'colvis',
                    collectionLayout: 'dt-button-collection fixed columns',
                    collectionTitle: 'Column visibility control'
                },
                {

                    extend: 'csv',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6,7,8],  // Adjust the column indices
                        format: {
                            header: function (data, columnIdx) {
                                return ["Student ID", "Class Code ID", "Student Name", "Father Name", "Admission Date", 'Student Cell No', "Card Dup Status", "Card Issued Status", 'RFID'][columnIdx];
                            }
                        }
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5,6,7,8],  // Adjust the column indices
                        format: {
                            header: function (data, columnIdx) {
                                return ["Student ID", "Class Code ID", "Student Name", "Father Name", "Admission Date", 'Student Cell No', "Card Dup Status", "Card Issued Status", 'RFID'][columnIdx];
                            }
                        }
                    }
                },
                {
                    text: '<i class="fa fa-level-up"></i>',
                    action: function () {
                        table.order([0, 'asc']).draw();
                    }
                },
                {
                    text: '<i class="fa fa-level-down"></i>',
                    action: function () {
                        table.order([0, 'desc']).draw();
                    }
                }
            ],
            language: {
                searchBuilder: {
                    title: {
                        0: 'Filter',
                        _: 'Filter (%d)'
                    }
                },
            },
            columnDefs: [
                {
                    targets: [8], // Assuming the 'Action' column is the last one
                    className: 'no-export' // Add a class to exclude this column from export
                },
                {
                    targets: '_all',
                    orderable: false
                }
            ],
            initComplete: function () {
                let myArray = ["Student ID", "Class Code ID", "Student Name", "Father Name", "Admission Date", 'Student Cell No', "Card Dup Status", "Card Issued Status", 'RFID'];
                let lastIndex = -1;
                let table = this;

                // Function to remove <br> tags from inputText
                function removeBrTags(inputText) {
                    return inputText.replace(/<br>/g, '');
                }

                // Function to initialize Select2 for a column
                function initSelect2(column) {
                    let select = $('<select class="select2"><option value="">' + myArray[column.index()] + '</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function () {
                            let val = $.fn.dataTable.util.escapeRegex($(this).val());
                            var cleanedText = removeBrTags(val);
                            column
                                .search(cleanedText ? '^' + cleanedText + '$' : '', true, false)
                                .draw(); // Redraw the DataTable with the updated search criteria
                        });

                    $('.select2').select2({ width: '100%' });

                    column.data().unique().sort().each(function (d, j) {
                        select.append('<option value="' + d + '">' + d + '</option>');
                    });
                }

                // Initialize Select2 for initially visible columns
                table.api().columns().every(function (index) {
                    if (myArray[index] == 'Action') {
                        return;
                    }

                    initSelect2(this);
                });

                // Event listener for column visibility changes
                table.on('column-visibility.dt', function (e, settings, column, state) {
                    if (state === true) {
                        // Column became visible, initialize Select2 for the column
                        initSelect2(table.api().column(column));
                    }
                });
            }
        });

        if ($('.alert').length) {
            $('.alert').addClass('alert-show');

            // Remove the alert after 5 seconds
            setTimeout(function () {
                $('.alert').fadeOut().hide();
            }, 10000);
        }


    });
</script>

@endsection

