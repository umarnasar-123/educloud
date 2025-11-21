@extends('layout.main')
@section('title', 'Defaulter Students Status')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Defaulter Students Status</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Defaulter Students Status</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row">
                                    <div class="col-12">
                                        @if (session()->has('success'))
                                            <div class="alert alert-success">
                                                {{ session()->get('success') }}
                                            </div>
                                        @endif
                                        @if (session()->has('errors'))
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
                                        <h1>Defaulter Students Status</h1>
                                        <p style="font-size: 16px;
                                        font-weight: 500;
                                        color: red;">This reports provides list of students who are defaulters with balance more than
                                            15,000 PKR.
                                            Note: This is an interactive report. User can extract various kinds of
                                            information
                                            based on the requirement.</p>
                                        <table id="example23"
                                            class="display nowrap table table-hover table-striped table-bordered"
                                            cellspacing="0" width="100%">
                                            <thead>

                                                <tr>
                                                    <th>Std Id</th>
                                                    <th>Gr No</th>
                                                    <th>Studen Cell No</th>
                                                    <th>Transport</th>
                                                    <th>Transport Station</th>
                                                    <th>Student Name</th>
                                                    <th>Student Faculty</th>
                                                    <th>Father Name</th>
                                                    <th>Class Code Id</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>

                                            <tbody>


                                                @foreach ($get_student_list as $key => $val)
                                                    <tr>
                                                        <td>{{ $val->student_id }}</td>
                                                        <td>{{ $val->gr_no }}</td>
                                                        <td>{{ $val->student_cell_no }}</td>
                                                        <td>{{ $val->transport }}</td>
                                                        <td>{{ $val->transport_station }}</td>
                                                        <td>{{ $val->student_name }}</td>
                                                        <td>{{ $val->student_faculty }}</td>
                                                        <td>{{ $val->father_name }}</td>
                                                        <td>{{ $val->class_code_id }}</td>
                                                        <td>{{ $val->balance }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </form>
                                    </div>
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
            $('#example23').DataTable({
        responsive: false,
        scrollY: 'calc(75vh - 200px)',
        scrollX: true,
        fixedHeader: true,
        dom: 'lBfrtip', // 'l' is added to display the length menu
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']], // 'All' added as an option
        buttons: [
               {
                   extend: 'copy',
                   text: 'Copy',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'csv',
                   text: 'CSV',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'excel',
                   text: 'Excel',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'pdfHtml5',
                   orientation: 'landscape',
                   customize: function(doc) {
                       doc.defaultStyle.fontSize = 10;
                       doc.styles.tableHeader.fontSize = 10;
                   },
                   text: 'PDF',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               },
               {
                   extend: 'print',
                   text: 'Print',
                   exportOptions: {
                       columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                   }
               }
           ],
           initComplete: function(settings, json) {
               var api = this.api();
               var columnCount = api.columns().count();

               api.columns().every(function(index) {
                   var column = this;
                   var columnHeader = $(column.header());
                   var title = columnHeader.text().trim();

                   // Exclude first and last columns from search input creation
                   if (index !== 0 && index !== columnCount - 1) {
                       var searchInput = $('<input type="text" placeholder="Search ' + title + '" style="display:block;"/>')
                           .appendTo(columnHeader)
                           .on('keyup change', function() {
                               if (column.search() !== this.value) {
                                   column.search(this.value).draw();
                               }
                           });

                       // Prevent search input from triggering table sorting on enter key press
                       searchInput.keydown(function(e) {
                           if (e.keyCode === 13) {
                               e.preventDefault();
                               e.stopPropagation();
                           }
                       });
                   }
               });
           }
        });

        $('#myTable_filter input').on('keyup change', function() {
            table.search(this.value).draw();
        });

            });
    </script>
@endsection

