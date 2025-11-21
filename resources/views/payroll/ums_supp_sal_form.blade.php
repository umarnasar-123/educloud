@extends('layout.main')
@section('title', 'HR Supplementary Payment List')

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
            <h4 class="text-themecolor">HR Supplementary Payment</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <a href="{{ route('supp_sal_excelupload') }}" class="btn btn-dark  m-l-15"><i
                            class="fa fa-plus-circle"></i> Excel Upload</a>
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
            <h4 class="card-title">HR Supplementary Payment Form</h4>

            <form id="supp_form">
                <table id="myTable" border="1">
                    <thead>
                        <tr>
                            <th>Emp ID</th>
                            <th>Emp Name</th>
                            <th>Salary For</th>
                            <th>Sal Paid Month</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Supp Amount</th>
                            <th>Remarks</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="adv[0][emp_id]" class="textbox emp_id"></td>
                            <td><input type="text" name="adv[0][emp_name]" class="textbox emmp_name"></td>
                            <td><input type="month" name="adv[0][salary_for]" class="textbox salaryfor"
                                    value="{{ date('Y-m') }}"></td>
                            <td><input type="month" name="adv[0][paid_month]" class="textbox paid_month"
                                    value="{{ date('Y-m') }}"></td>
                            <td><input type="date" name="adv[0][from_date]" class="textbox fromDate"></td>
                            <td><input type="date" name="adv[0][to_date]" class="textbox toDate"></td>
                            <td><input type="hidden" name="adv[0][gross_sal]" class="textbox gr_sal"><input type="text"
                                    name="adv[0][supp_amount]" class="textbox suppAmount"></td>
                            <td><input type="text" name="adv[0][remarks]" class="textbox"></td>
                            <td>
                                <select name="adv[0][type]" class="last_textbox">
                                    <option value="">-Select-</option>
                                    <option value="ALL_SUPP">ALL_SUPP</option>
                                    <option value="VISITING">VISITING</option>
                                    <option value="EXAMINATION">EXAMINATION</option>
                                    <option value="HOUSE_OFFICERS">HOUSE_OFFICERS</option>
                                    <option value="FCPS">FCPS</option>
                                    <option value="TRAINEE">TRAINEE</option>
                                    <option value="DAILY_WAGES">DAILY_WAGES</option>
                                    <option value="OVERTIME">OVERTIME</option>
                                    <option value="INCREMENT_ARREARS">INCREMENT_ARREARS</option>
                                    <option value="GRATUITY">GRATUITY</option>
                                    <option value="LEAVE_ENCASHMENT">LEAVE_ENCASHMENT</option>
                                    <option value="OTHER_ALLOWANCES">OTHER_ALLOWANCES</option>
                                    <option value="TRANSPORT_ALLOWANCE">TRANSPORT_ALLOWANCE</option>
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

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Supplementary Payment List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable2" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Emp ID</th>
                            <th>Salary For</th>
                            <th>Salary Paid Month</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Gross Salary</th>
                            <th>Supp Amount</th>
                            <th>Remarks</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody id="supp_listing">
                        @foreach ($supp_sal as $key => $val)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $val->emp_code }} ({{ $val->emp_name }})</td>
                                <td>{{ isset($val->sal_for) ? date('d-M-Y', strtotime($val->sal_for)) : '-' }}</td>
                                <td>{{ isset($val->sal_paid_mnth) ? date('d-M-Y', strtotime($val->sal_paid_mnth)) : '-' }}
                                </td>
                                <td>{{ isset($val->frdate) ? date('d-M-Y', strtotime($val->frdate)) : '-' }}</td>
                                <td>{{ isset($val->todate) ? date('d-M-Y', strtotime($val->frdate)) : '-' }}</td>
                                <td>{{ number_format($val->grsal) }}</td>
                                <td>{{ number_format($val->supamt) }}</td>
                                <td>{{ $val->remarks }}</td>
                                <td>{{ $val->type }}</td>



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
                var today = new Date();
                var currentMonth = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2);
                var counter = $("#counter").val();
                var currentTabIndex = $('#myTable input, #myTable select').length + 1;
                var newRow = $('<tr>');


                newRow.append(`<td><input type="text" name="adv[` + counter + `][emp_id]" class="textbox emp_id"></td>
                    <td><input type="text" name="adv[` + counter + `][emp_name]" class="textbox emmp_name"></td>
                    <td><input type="month" name="adv[` + counter +
                    `][salary_for]" class="textbox salaryfor" value="` + currentMonth + `"></td>
                    <td><input type="month" name="adv[` + counter + `][paid_month]" class="textbox" value="` +
                    currentMonth + `"></td>
                    <td><input type="date" name="adv[` + counter + `][from_date]" class="textbox fromDate"></td>
                    <td><input type="date" name="adv[` + counter + `][to_date]" class="textbox toDate"></td>
                    <td><input type="hidden" name="adv[` + counter +
                    `][gross_sal]" class="textbox gr_sal" ><input type="text" name="adv[` + counter + `][supp_amount]" class="textbox suppAmount"></td>
                    <td><input type="text" name="adv[` + counter + `][remarks]" class="textbox"></td>
<td>
                        <select name="adv[` + counter + `][type]" class="last_textbox">
                            <option value="">-Select-</option>
                            <option value="ALL_SUPP">ALL_SUPP</option>
                            <option value="VISITING">VISITING</option>
                            <option value="EXAMINATION">EXAMINATION</option>
                            <option value="HOUSE_OFFICERS">HOUSE_OFFICERS</option>
                            <option value="FCPS">FCPS</option>
                            <option value="TRAINEE">TRAINEE</option>
                            <option value="DAILY_WAGES">DAILY_WAGES</option>
                            <option value="OVERTIME">OVERTIME</option>
                            <option value="INCREMENT_ARREARS">INCREMENT_ARREARS</option>
                            <option value="GRATUITY">GRATUITY</option>
                            <option value="LEAVE_ENCASHMENT">LEAVE_ENCASHMENT</option>
                            <option value="OTHER_ALLOWANCES">OTHER_ALLOWANCES</option>
                            <option value="TRANSPORT_ALLOWANCE">TRANSPORT_ALLOWANCE</option>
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

        jQuery('#myTable').on('focusout', '.salaryfor', function() {
            var parentTr = $(this).closest('tr');
            var salary_for = parentTr.find('.salaryfor').val();

            if (salary_for !== null && salary_for !== undefined && salary_for.includes('-')) {

            } else {
                var modifiedvalue = salary_for.slice(0, 3) + '-' + salary_for.slice(3)
                parentTr.find('.salaryfor').val(modifiedvalue);
            }


        });


        jQuery('#myTable').on('focusout', '.paid_month', function() {
            var parentTr = $(this).closest('tr');
            var salary_for = parentTr.find('.paid_month').val();


            if (salary_for !== null && salary_for !== undefined && salary_for.includes('-')) {

            } else {
                var modifiedvalue = salary_for.slice(0, 3) + '-' + salary_for.slice(3)
                parentTr.find('.paid_month').val(modifiedvalue);
            }

        });

        let per_day_pay = 0;

        $('#myTable').on('focusout', '.fromDate', function() {
            var parentTr = $(this).closest('tr');
            var fromDate = parentTr.find('.fromDate').val();
            var from_date_day = fromDate.split('-')[0];
            var from_date_month = fromDate.split('-')[1];
            var from_date_year = fromDate.split('-')[2];

            function daysInMonth(month, year) {
                return new Date(year, month, 0).getDate();
            }

            function GFG_Fun() {
                let month = from_date_month;
                let year = from_date_year;
                // console.log("Number of days in " + month + " month of the year " + year + " is " + daysInMonth(month, year));

                // Access the stored grossSalary from the parent row
                let grossSalary = parentTr.data('grossSalary');
                // console.log(grossSalary);

                per_day_pay = grossSalary / daysInMonth(month, year);
                // console.log(per_day_pay);
            }

            GFG_Fun();
        });

        $('#myTable').on('focusout', '.toDate', function() {
            var parentTr = $(this).closest('tr');
            var toDate = parentTr.find('.toDate').val();

            var fromDate = parentTr.find('.fromDate').val();

            function daysDifference(firstDate, secondDate) {
                function parseDate(dateStr) {
                    var parts = dateStr.split('-');
                    var day = parseInt(parts[0], 10);
                    var month = parseInt(parts[1], 10) - 1;
                    var year = parseInt(parts[2], 10);
                    return new Date(year, month, day);
                }

                var startDay = parseDate(firstDate);
                var endDay = parseDate(secondDate);

                var millisBetween = Math.abs(endDay.getTime() - startDay.getTime());

                var days = Math.ceil(millisBetween / (1000 * 3600 * 24)) + 1;

                return days;
            }

            var days = daysDifference(fromDate, toDate);
            // console.log('Days of 2 different dates:', days);

            var supp_amount = per_day_pay * days;
            // console.log('Supplimentry amount is ', supp_amount);

            var final_supp_amount = Math.floor(supp_amount)

            parentTr.find('.suppAmount').val(final_supp_amount);



            // console.log('To Date',toDate);
            // console.log('From Date',fromDate);
        })


        $('.save').on('click', function() {
            $("#loadingIcon").show();
            var data = [];

            $('table#myTable tbody tr').each(function() {
                var row = $(this);
                var rowData = {
                    emp_id: row.find('input[name*="[emp_id]"]').val(),
                    emp_name: row.find('input[name*="[emp_name]"]').val(),
                    salary_for: row.find('input[name*="[salary_for]"]').val(),
                    paid_month: row.find('input[name*="[paid_month]"]').val(),
                    from_date: row.find('input[name*="[from_date]"]').val(),
                    to_date: row.find('input[name*="[to_date]"]').val(),
                    grsal: row.find('input[name*="[gross_sal]"]').val(),
                    supp_amount: row.find('input[name*="[supp_amount]"]').val(),
                    remarks: row.find('input[name*="[remarks]"]').val(),
                    type: row.find('select[name*="[type]"]').val()
                };

                data.push(rowData);

            });

            $.ajax({
                url: "{{ route('supp_sal_form-postSave') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    data: data
                },
                success: function(data) {
                    $("#content").html(data[0]);
                    $("#processDataInput").val(data[1]);

                    $("#loadingIcon").hide();
                    document.getElementById("supp_form").reset();
                    $('#supp_listing').html(data);

                }
            });

            // console.log(data); // Output the array of objects to the console
        });
    </script>

@endsection
