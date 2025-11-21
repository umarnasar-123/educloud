@extends('layout.finance_main')
@section('title','Faculty/Functional Area')

@section('main')
<style>
    #example23 input[type="text"] {
    display: block;
}
</style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Faculty/Functional Area</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Faculty/Functional Area</li>
                    <a href="{{route('create-faculty')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i> Add New Faculty</a>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">

                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Faculty</th>
                                <th>Company</th>
                                <th>Old Faculty Id's</th>
                                <th class="no-export">Action</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($faculties as $key => $val)
                                                        <tr>
                                                            <td>{{++$key}}</td>
                                                            <td>({{$val->faculty_code}}) {{$val->faculty_name}}</td>
                                                            <td>({{$val->company_code}}) {{$val->company_name}}</td>
                                                            <td>{{$val->old_faculty_id1}} &nbsp;&nbsp;
                                                            {{$val->old_faculty_id2}} &nbsp;&nbsp;
                                                            {{$val->old_faculty_id3}} &nbsp;&nbsp;
                                                            {{$val->old_faculty_id4}} &nbsp;&nbsp;
                                                            {{$val->old_faculty_id5}} &nbsp;&nbsp;
                                                            {{$val->old_faculty_id6}}</td>
                                                            <td class="no-export"><a href="{{route('edit-faculty')}}?id={{base64_encode($val->id)}}" class="btn btn-primary">Edit</a></td>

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
        scrollY: 'calc(75vh - 200px)', // Adjust the height as needed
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
