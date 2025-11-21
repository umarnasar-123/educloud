@extends('layout.main')
@section('title', 'Loan Adjustment')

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
            <h4 class="text-themecolor">Loan Adjustment</h4>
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
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
            <h4 class="card-title">Loan Adjustment Form</h4>


            @if (!$loan_adjustment->isEmpty())

                <form id="supp_form">
                    <table id="myTable" class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Emp ID</th>
                                <th>Emp Name</th>
                                <th>Type</th>
                                <th>Start Date</th>
                                <th>Adj Date</th>
                                <th>Amount</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loan_adjustment as $key => $val)
                                <tr>
                                    <td>
                                        {{ $val->emp_code }}
                                        <input type="hidden" name="adv[{{ ++$key }}][emp_id]" class="textbox emp_id"
                                            value="{{ $val->emp_code }}" readonly>
                                    </td>
                                    <td>
                                        @php
                                            $get_emp_name = DB::table('employees')
                                                ->where('emp_id', $val->emp_code)
                                                ->first();
                                        @endphp
                                        {{ $get_emp_name->emp_name }}
                                    </td>
                                    <td>
                                        @php
                                            $deductionid = $val->type == 'P' ? 11 : ($val->type == 'O' ? 13 : null);
                                            $deductiontitle =
                                                $val->type == 'P'
                                                    ? 'PF Loan'
                                                    : ($val->type == 'O'
                                                        ? 'Other Loan'
                                                        : null);
                                        @endphp
                                        <input type="hidden" name="adv[{{ ++$key }}][deduction_id]"
                                            value="{{ $deductionid }}">
                                        <input type="hidden" name="adv[{{ ++$key }}][type]"
                                            value="{{ $val->type }}">
                                        <input type="hidden" value="{{ $deductiontitle }}" readonly>
                                        {{ $deductiontitle }}
                                    </td>
                                    <td>
                                        <input type="hidden" name="adv[{{ ++$key }}][sdate]" class="textbox"
                                            value="{{ date('Y-m-d', strtotime($val->sdate)) }}" readonly>
                                        {{ date('d-M-Y', strtotime($val->sdate)) }}
                                    </td>
                                    <td>
                                        {{ date('d-M-Y', strtotime($val->adjdate)) }}
                                    </td>
                                    <td>
                                        <input type="text" name="adv[{{ ++$key }}][amount]" class="textbox"
                                            value="{{ $val->adjamt }}">
                                    </td>
                                    <td>
                                        <input type="text" name="adv[{{ ++$key }}][remarks]" class="textbox"
                                            value="{{ $val->remarks }}" style="width: 612px;">
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                    <br>
                    <br>
                    <button type="button" class="btn btn-primary save">Save</button>


                </form>
            @else
                <a href="{{ url('emp/loan/process') }}" class="btn btn-dark loanprocess">Run Loan Process</a>
            @endif
        </div>



    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <script>
        $('.save').on('click', function() {
            $("#loadingIcon").show();
            var data = [];

            $('table#myTable tbody tr').each(function() {
                var row = $(this);
                var rowData = {
                    emp_id: row.find('input[name*="[emp_id]"]').val(),
                    amount: row.find('input[name*="[amount]"]').val(),
                    type: row.find('input[name*="[type]"]').val(),
                    deduction_id: row.find('input[name*="[deduction_id]"]').val(),
                    sdate: row.find('input[name*="[sdate]"]').val(),
                    remarks: row.find('input[name*="[remarks]"]').val()
                };

                data.push(rowData);

            });

            $.ajax({
                url: "{{ route('emp-loan-adjustment-form-save') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    data: data
                },
                success: function(data) {
                    $("#loadingIcon").hide();
                    alert('Updated Successfully');
                }
            });

            // console.log(data); // Output the array of objects to the console
        });


        $('.loanprocess').click(function(e) {
            e.preventDefault();
            $("#loadingIcon").show();

            // Wait for a brief moment to show the loading icon, then navigate to the href
            var href = $(this).attr('href');
            setTimeout(function() {
                window.location.href = href;
            }, 500); // You can adjust the delay as needed
        });
    </script>

@endsection
