@extends('layout.main')
@section('title', 'Employees Deduction')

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
            <h4 class="text-themecolor">Employees Deduction</h4>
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
            <h4 class="card-title">Employees Deduction Form</h4>

            <form id="supp_form">
                <table id="myTable" border="1">
                    <thead>
                        <tr>
                            <th>Emp ID</th>
                            <th>Emp Name</th>
                            <th>Amount</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="adv[0][emp_id]" class="textbox emp_id"></td>
                            <td><input type="text" name="adv[0][emp_name]" class="textbox emmp_name"></td>
                            <td><input type="text" name="adv[0][amount]" class="textbox"></td>
                            <td>
                                <select name="adv[0][type]" class="last_textbox">
                                    <option value="">-Select-</option>
                                    <option value="1">Medical Insurance</option>
                                    <option value="2">Provident Fund</option>
                                    <option value="3">Advance Salary</option>
                                    <option value="5">Other Salary Deduction</option>
                                    <option value="6">Pick and Drop Deduction</option>
                                    <option value="8">Other Deduction</option>
                                    <option value="15">Education Fee</option>
                                    <option value="17">Without Pay</option>
                                </select>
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
    {{--    {{$val->type}} --}}
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Employees Deduction List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable2" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Emp ID</th>
                            <th>Amount</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody id="supp_listing">
                        @foreach ($other_ded as $key => $val)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $val->emp_id . ' (' . $val->emp_name . ')' }}</td>
                                <td>{{ number_format($val->amount) }}</td>
                                <td>{{ $val->deduction_name }}</td>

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

    <script>
        jQuery(document).ready(function($) {
            function addRow() {

                var counter = $("#counter").val();
                var currentTabIndex = $('#myTable input, #myTable select').length + 1;
                var newRow = $('<tr>');


                newRow.append(`<td><input type="text" name="adv[` + counter + `][emp_id]" class="textbox emp_id"></td>
                    <td><input type="text" name="adv[` + counter + `][emp_name]" class="textbox emmp_name"></td>
                    <td><input type="text" name="adv[` + counter + `][amount]" class="textbox"></td>
                    <td><select name="adv[` + counter + `][type]" class="last_textbox">
                            <option value="">-Select-</option>
                            <option value="1">Medical Insurance</option>
    <option value="2">Provident Fund</option>
    <option value="3">Advance Salary</option>
    <option value="5">Other Salary Deduction</option>
    <option value="6">Pick and Drop Deduction</option>
    <option value="8">Other Deduction</option>
    <option value="15">Education Fee</option>
    <option value="17">Without Pay</option>
                        </select>
                    </td>`);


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


        $('#myTable').on('focusout', '.emp_id', function() {
            var parentTr = $(this).closest('tr');
            var empId = parentTr.find('.emp_id').val();

            $.ajax({
                url: "{{ route('supp_sal_form-post') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    emp_id: empId
                },
                success: function(data) {
                    // Update emp_name inside the same parent tr
                    parentTr.find('.emmp_name').val(data[0].emp_name);
                    var grossSalary = data[0].gross_salary;

                    parentTr.find('.gr_sal').val(grossSalary);

                    // Store grossSalary in the parent row for later access
                    parentTr.data('grossSalary', grossSalary);
                }
            });
        });



        $('.save').on('click', function() {
            $("#loadingIcon").show();
            var data = [];

            $('table#myTable tbody tr').each(function() {
                var row = $(this);
                var rowData = {
                    emp_id: row.find('input[name*="[emp_id]"]').val(),
                    amount: row.find('input[name*="[amount]"]').val(),
                    type: row.find('select[name*="[type]"]').val()
                };

                data.push(rowData);

            });

            $.ajax({
                url: "{{ route('emp-other-deduction-form-save') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    data: data
                },
                success: function(data) {
                    $("#loadingIcon").hide();
                    document.getElementById("supp_form").reset();
                    $('#supp_listing').html(data);

                }
            });

            // console.log(data); // Output the array of objects to the console
        });
    </script>

@endsection
