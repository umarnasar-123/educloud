@extends('layout.main')
@section('title', 'Scroll Student Listing')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <style>
        input.textbox.salaryfor {
            text-transform: capitalize;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Scroll Student Listing</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>

                </ol>
            </div>
        </div>
    </div>
    <div id="loadingIcon"
         style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{ asset('/public/loading_icon/grey_style.gif') }}" width="10%"
             style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="card">
        <div class="card-body">

            <form id="supp_form">
                <table id="myTable" border="1" class="table table-bordered table-striped table-responsive">
                    <thead>
                    <tr>
                        <th rowspan="2" style="text-align: center">Enrollment No</th>
                        <th rowspan="2">Student Name</th>
                        <th rowspan="2">Father Name</th>
                        <th rowspan="2" style="text-align: center">Birth Date</th>
                        <th colspan="2" style="text-align: center">Degree</th>
                        <th rowspan="2" style="text-align: center">Institute</th>
                        <th rowspan="2" style="text-align: center">Exam Year</th>
                        <th rowspan="2" style="text-align: center">Session</th>
                        <th colspan="2" style="text-align: center">Degree</th>
                        <th rowspan="2" style="text-align: center">Status</th>
                        <th colspan="2" style="text-align: center">Conv Form</th>

                        <th rowspan="2" style="text-align: center">CGPA/ Marks</th>
                        <th rowspan="2" style="text-align: center">Student Batch</th>
                        <th rowspan="2" style="text-align: center">Print</th>
                    </tr>
                    <tr>
                        <th style="text-align: center">Code</th>
                        <th style="text-align: center">Name</th>
                        <th style="text-align: center">Number</th>
                        <th style="text-align: center">Date</th>
                        <th style="text-align: center">Number</th>
                        <th style="text-align: center">Date</th>
                    </tr>

                    </thead>
                    <tbody>
                    <tr>
                        <td><input type="text" name="adv[0][enrollment_no]"  class="textbox enrollment_no form-control" required></td>
                        <td><input type="text" name="adv[0][student_name]" class="textbox student_name form-control" required></td>
                        <td><input type="text" name="adv[0][father_name]" class="textbox father_name form-control" required></td>
                        <td><input type="date" name="adv[0][dob]" class="textbox dob form-control" required></td>
                        <td><input type="text" name="adv[0][code]" class="textbox code form-control" required></td>
                        <td><input type="text" name="adv[0][d_name]" class="textbox dname form-control" required></td>
                        <td><input type="text" name="adv[0][institute]" class="textbox form-control" required></td>
                        <td><input type="text" name="adv[0][year]" class="textbox form-control" required></td>
                        <td><input type="text" name="adv[0][session]" class="textbox form-control"></td>
                        <td><input type="text" name="adv[0][d_number]" class="textbox form-control" required></td>
                        <td><input type="date" name="adv[0][d_date]" class="textbox form-control" required></td>
                        <td>
                            <select name="adv[0][status]" class="form-control">
                                <option value="Running">Running</option>
                                <option value="Recipient">Recipient</option>
                                <option value="Absentia">Absentia</option>
                            </select>
                        </td>
                        <td><input type="text" name="adv[0][convo_number]" class="textbox form-control" required></td>
                        <td><input type="date" name="adv[0][convo_date]" class="textbox form-control" required></td>
                        <td><input type="text" name="adv[0][cgpa]" class="textbox form-control" required></td>
                        <td><input type="text" name="adv[0][student_batch]" class="textbox last_textbox form-control" required></td>
                        <td>
                            <input type="checkbox" name="adv[0][degree_print]" value="Y">
                            <input type="hidden" id="counter" value="1">
                        </td>
                    </tr>
                    </tbody>
                </table>
                <br>
                <br>
                <button type="button" class="btn btn-dark save">Save</button>

            </form>
        </div>


    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Student Scroll List</h4>
            <div class="table-responsive m-t-40">

                <table id="myTable2" class="table table-bordered table-striped">
                    <tr>
                        <td>Date</td>
                        <td></td>
                        <td>Convocation Year</td>
                        <td></td>
                        <td>Held On</td>
                        <td></td>
                        <td>Conferred By</td>
                        <td></td>
                    </tr>
                </table>


                <table id="myTable2" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th rowspan="2" style="text-align: center">Enrollment No</th>
                        <th rowspan="2">Student Name</th>
                        <th rowspan="2">Father Name</th>
                        <th rowspan="2" style="text-align: center">Birth Date</th>
                        <th colspan="2" style="text-align: center">Degree</th>
                        <th rowspan="2" style="text-align: center">Institute</th>
                        <th rowspan="2" style="text-align: center">Exam Year</th>
                        <th rowspan="2" style="text-align: center">Session</th>
                        <th colspan="2" style="text-align: center">Degree</th>
                        <th rowspan="2" style="text-align: center">Status</th>
                        <th colspan="2" style="text-align: center">Conv Form</th>

                        <th rowspan="2" style="text-align: center">CGPA/ Marks</th>
                        <th rowspan="2" style="text-align: center">Student Batch</th>
                        <th rowspan="2" style="text-align: center">Print</th>
                    </tr>
                    <tr>
                        <th style="text-align: center">Code</th>
                        <th style="text-align: center">Name</th>
                        <th style="text-align: center">Number</th>
                        <th style="text-align: center">Date</th>
                        <th style="text-align: center">Number</th>
                        <th style="text-align: center">Date</th>
                    </tr>

                    </thead>
                    <tbody id="supp_listing">


                    @foreach($table as $row)
                        <tr>
                            <td>{{$row->enrol_no}}</td>
                            <td>{{$row->name}}</td>
                            <td>{{$row->fname}}</td>
                            <td>{{$row->birth_date}}</td>
                            <td>{{$row->degree_title_code}}</td>
                            <td>{{$row->short_name}}</td>
{{--                            <td>{{$row->institute}}</td>--}}
                            <td>institute</td>
                            <td>{{ date('Y', strtotime($row->last_exam_date)) }}</td>
                            <td>{{$row->sess}}</td>
                            <td>{{$row->degree_number}}</td>
                            <td>{{$row->degree_date}}</td>
                            <td>{{$row->status}}</td>
                            <td>{{$row->convo_form_number}}</td>
                            <td>{{$row->convo_form_rcvng_date}}</td>
                            <td>{{$row->cgpa}}</td>
                            <td>{{$row->student_batch}}</td>
                            <td>{{$row->printing}}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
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
    <script>

        $(document).ready(function() {
            // responsive table
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#myTable2').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        jQuery(document).ready(function($) {
            function addRow() {
                var today = new Date();
                var currentMonth = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2);
                var counter = $("#counter").val();
                var currentTabIndex = $('#myTable input, #myTable select').length + 1;
                var newRow = $('<tr>');


                newRow.append(`<td><input type="text" name="adv[` + counter + `][enrollment_no]" class="textbox enrollment_no" required></td>
                    <td><input type="text" name="adv[` + counter + `][student_name]" class="textbox student_name" required></td>
                    <td><input type="text" name="adv[` + counter + `][father_name]" class="textbox father_name" required></td>
                    <td><input type="date" name="adv[` + counter + `][dob]" class="textbox dob" required></td>
                    <td><input type="text" name="adv[` + counter + `][code]" class="textbox code" required></td>
                    <td><input type="text" name="adv[` + counter + `][d_name]" class="textbox d_name" required></td>
                    <td><input type="text" name="adv[` + counter + `][institute]" class="textbox" required></td>
                    <td><input type="text" name="adv[` + counter + `][year]" class="textbox" required></td>
                    <td><input type="text" name="adv[` + counter + `][session]" class="textbox" required></td>
                    <td><input type="text" name="adv[` + counter + `][d_number]" class="textbox" required></td>
                    <td><input type="date" name="adv[` + counter + `][d_date]" class="textbox" required></td>
                    <td>
                        <select name="adv[` + counter + `[status]" class="">
                            <option value="Running">Running</option>
                            <option value="Recipient">Recipient</option>
                            <option value="Absentia">Absentia</option>
                        </select>
                    </td>
                    <td><input type="text" name="adv[` + counter + `][convo_number]" class="textbox" required></td>
                    <td><input type="date" name="adv[` + counter + `][convo_date]" class="textbox" required></td>
                    <td><input type="text" name="adv[` + counter + `][cgpa]" class="textbox" required></td>
                    <td><input type="text" name="adv[` + counter + `][student_batch]" class="textbox last_textbox" required></td>
                    <td><input type="checkbox" name="adv[` + counter + `][degree_print]" value="Y"></td>`);


                $('#myTable tbody').append(newRow);

                $("#counter").val(eval(counter) + 1);
            }

            // Delegate the focus event to dynamically added last_textbox elements
            $('#myTable').on('focus', '.last_textbox', function() {

                var parentTr = $(this).closest('tr');
                var empId = parentTr.find('.emp_id').val();

                if (empId === '') {

                } else {
                    addRow();
                    $(this).removeClass(
                        'last_textbox'); // Remove last_textbox class from current last input
                }
            });
        });
    </script>
    <script>
        // $('#myTable').DataTable({
        //     responsive: true
        // });
        //



        $('.save').on('click', function() {
            $("#loadingIcon").show();
            var data = [];

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'mr-2 btn btn-danger'
                },
                buttonsStyling: false,
            })

            $('table#myTable tbody tr').each(function() {
                var row = $(this);
                var rowData = {
                    enrollment_no: row.find('input[name*="[enrollment_no]"]').val(),
                    student_name: row.find('input[name*="[student_name]"]').val(),
                    father_name: row.find('input[name*="[father_name]"]').val(),
                    dob: row.find('input[name*="[dob]"]').val(),
                    code: row.find('input[name*="[code]"]').val(),
                    d_name: row.find('input[name*="[d_name]"]').val(),
                    institute: row.find('input[name*="[institute]"]').val(),
                    year: row.find('input[name*="[year]"]').val(),
                    session: row.find('input[name*="[session]"]').val(),
                    d_number: row.find('input[name*="[d_number]"]').val(),
                    d_date: row.find('input[name*="[d_date]"]').val(),
                    status: row.find('select[name*="[status]"]').val(),
                    convo_number: row.find('input[name*="[convo_number]"]').val(),
                    convo_date: row.find('input[name*="[convo_date]"]').val(),
                    cgpa: row.find('input[name*="[cgpa]"]').val(),
                    student_batch: row.find('input[name*="[student_batch]"]').val(),
                    degree_print: row.find('input[name*="[degree_print]"]').val()
                };

                data.push(rowData);

            });


            $.ajax({
                url: "{{ route('student-scroll-save') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    data: data
                },
                success: function(data) {
                    //$("#content").html(data[0]);
                    //$("#processDataInput").val(data[1]);

                    $("#loadingIcon").hide();
                    document.getElementById("supp_form").reset();

                    $('#supp_listing').html(data);

                    swalWithBootstrapButtons.fire(
                        'Record Saved Successfully',
                        '',
                        'success'
                    )

                }
            });

        });
    </script>

@endsection
