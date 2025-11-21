@extends('layout.main')
@section('title','HR Employees Leaves')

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
            <h4 class="text-themecolor">HR Employees Leaves</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                </ol>
            </div>
        </div>
    </div>
    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Employees Leaves Form</h4>

<form id="supp_form">
            <table id="myTable" border="1">
                <thead>
                <tr>
                    <th>Emp ID</th>
                    <th>Emp Name</th>
                    <th>Gross Salary</th>
                    <th>Leaves Days</th>
                    <th>Amount</th>
                    <th>Faculty</th>
                    <th>Designation</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><input type="text" name="adv[0][emp_id]" class="textbox emp_id" ></td>
                    <td><input type="text" name="adv[0][emp_name]" class="textbox emmp_name" ></td>
                    <td><input type="text" name="adv[0][gross_salary]" class="textbox gross_salary" ></td>
                    <td><input type="text" name="adv[0][leave_days]"  class="textbox leave_days" ></td>
                    <td><input type="text" name="adv[0][amount]" class="textbox amount" ></td>
                    <td><input type="text" name="adv[0][faculty]" class="textbox faculty" ></td>
                    <td><input type="text" name="adv[0][designation]" class="textbox designation last_textbox" >
                        <input type="hidden" id="counter" value="1"></td>
                </tr>
                </tbody>
            </table>
    <br>
    <br>
                <button type="button" class="btn btn-primary save" >Save</button>


</form>
        </div>



    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Employees Leaves List</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable2" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Leave Days</th>
                        <th>Leave Amount</th>
                    </tr>
                    </thead>
                    <tbody id="supp_listing">
                    @foreach($leave_ded as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->emp_code}}</td>
                            <td>{{$val->lev_days}}</td>
                            <td>{{$val->lev_amount}}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script>
        jQuery(document).ready(function($) {
            function addRow() {

                var counter = $("#counter").val();
                var currentTabIndex = $('#myTable input, #myTable select').length + 1;
                var newRow = $('<tr>');


                newRow.append(`<td><input type="text" name="adv[`+counter+`][emp_id]" class="textbox emp_id"></td>
                    <td><input type="text" name="adv[`+counter+`][emp_name]" class="textbox emmp_name"></td>
                    <td><input type="text" name="adv[`+counter+`][gross_salary]" class="textbox gross_salary"></td>
                    <td><input type="text" name="adv[`+counter+`][leave_days]" class="textbox leave_days"></td>
                    <td><input type="text" name="adv[`+counter+`][amount]" class="textbox amount"></td>
                    <td><input type="text" name="adv[`+counter+`][faculty]" class="textbox faculty"></td>
                    <td><input type="text" name="adv[`+counter+`][designation]" class="textbox designation last_textbox"></td>`);


                $('#myTable tbody').append(newRow);

                $("#counter").val(eval(counter)+1);
            }

            // Delegate the focus event to dynamically added last_textbox elements
            $('#myTable').on('focus', '.last_textbox', function() {

                var parentTr = $(this).closest('tr');
                var empId = parentTr.find('.emp_id').val();

                if(empId === '') {

                } else {
                    addRow();
                    $(this).removeClass('last_textbox'); // Remove last_textbox class from current last input
                }
            });
        });
    </script>
    <script>


        $('#myTable').on('focusout', '.emp_id', function() {
            var parentTr = $(this).closest('tr');
            var empId = parentTr.find('.emp_id').val();

            $.ajax({
                url: "{{ route('emp-leave-insert-form-faculty') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    emp_id: empId
                },
                success: function(data) {
                    // Update emp_name inside the same parent tr
                    parentTr.find('.emmp_name').val(data[0].emp_name);
                    var grossSalary = data[0].gross_salary;

                    parentTr.find('.gross_salary').val(grossSalary);
                    parentTr.find('.faculty').val(data[0].faculty_short_name);
                    parentTr.find('.designation').val(data[0].designation);

                    // Store grossSalary in the parent row for later access
                    parentTr.data('grossSalary', grossSalary);
                }
            });
        });


        $("#myTable").on('blur', '.leave_days', function (){
            var parentTr = $(this).closest('tr');
            var leave_days = parentTr.find('.leave_days').val();
            var gross_salary = parentTr.find('.gross_salary').val();

            var date = new Date({{date('Y')}}, {{date('m')}}, 0).getDate();

            var ded_amount = gross_salary / date * leave_days;

            var final_ded = ded_amount.toFixed(0);

            parentTr.find('.amount').val(final_ded);

        })


        $('.save').on('click', function() {
            $("#loadingIcon").show();
            var data = [];

            $('table#myTable tbody tr').each(function() {
                var row = $(this);
                var rowData = {
                    emp_id: row.find('input[name*="[emp_id]"]').val(),
                    leave_days: row.find('input[name*="[leave_days]"]').val(),
                    amount: row.find('input[name*="[amount]"]').val()
                };

                data.push(rowData);

            });

            $.ajax({
                url: "{{ route('emp-leave-insert-form-faculty-save') }}",
                type: "POST",
                data: { "_token": "{{ csrf_token() }}",
                    data:data},
                success: function (data) {
                    $("#loadingIcon").hide();
                    document.getElementById("supp_form").reset();
                    $('#supp_listing').html(data);

                }
            });

            // console.log(data); // Output the array of objects to the console
        });









    </script>

@endsection
