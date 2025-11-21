@extends('layout.main')
@section('title','Post Other Remuneration')

@section('main')


<style>
    table thead tr th {
        background: #333f4f;
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    tbody tr td {
        border: 2px solid #333F4F !important;
    }

    .table thead tr th {
        font-size: 12px;
    }

    tbody tr td {
        font-size: 12px;
    }

    .Btn:hover {
        box-shadow: 0 3px 12px 0 #333F4F;
        transition: all 0.9s ease;
        font-weight: 600;
        background: #fff;
        color: #333F4F;
    }

    .Btn {
        background: #333F4F;
    }
</style>



<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Post Payroll Into History</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Post Other Remuneration</a></li>
{{--                <li class="breadcrumb-item active">HR Add New Post Payroll</li>--}}
            </ol>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 ">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">HR Add New Post Payroll</h4>
                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                     style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <button class="btn Btn btn-tumblr" type="button" id="create_form">Create
                        New</button>
                    <button class="btn Btn btn-tumblr" type="submit" name="submit_type" id="save"
                            value="save">Save</button>
                    <button type="submit" class="btn Btn btn-tumblr" name="submit_type" value="save_as_draft">Save as
                        Draft</button>
                    <button type="button" id="print" class="btn Btn btn-tumblr" disabled>Print</button>
                    <button id="view" class="btn Btn btn-tumblr">Listing</button>
                    <button id="form" class="btn Btn btn-tumblr">Form</button>
                </div>
                {{-- <h5 class="card-subtitle">made with bootstrap elements</h5> --}}
                <form class="form pt-3" method="POST"  >
                    @CSRF
                    <div class="row align-items-center">
                        <div class="form-group col-md-4">
                            <label>Company</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                {{-- <input type="text" name="designation_id" value="{{$id}}" readonly required class="form-control" placeholder="Designation ID" aria-label="Username" aria-describedby="basic-addon11"> --}}
                                <select name="assign_company" id="check_assign_company"
                                        class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select Company</option>
                                    @foreach ($companies as $item)
                                        <option value="{{ $item->company_code }}">
                                            {{ $item->company_name . ' - (' . $item->company_code . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if ($errors->first('company_code'))
                            <div class="text-danger">
                                {{ $errors->first('company_code') }}
                            </div>
                        @endif
                        <div class="form-group col-md-3">
                            <label>Paid Month</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="month" name="paid_month" id="paid_month" minlength="5"
                                       maxlength="30" required class="form-control" placeholder="Paid Month">
                            </div>
                        </div>
                        @if ($errors->first('paid_month'))
                            <div class="text-danger">
                                {{ $errors->first('paid_month') }}
                            </div>
                        @endif
                        <div class="form-group col-md-3">
                            <label>Posting Date</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="date" name="posting_date" id="posting_date" minlength="5"
                                       maxlength="30" required class="form-control" placeholder="Posting Date">
                            </div>
                        </div>
                        @if ($errors->first('posting_date'))
                            <div class="text-danger">
                                {{ $errors->first('posting_date') }}
                            </div>
                        @endif

                        <div class="form-group col-md-2">
                            <button type="button" id="other_remuneration" class="btn btn-success mr-2">Load Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<div class="card show_table">

    <div class="card-body">
        <h4 class="card-title"></h4>
        <h6 class="card-subtitle"></h6>
        <div class="table-responsive scrollitm-t-40">
            <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                   cellspacing="0" width="100%">

                <thead>
                <tr>
                    <th>S.NO</th>
                    <th>EMP CODE</th>
                    <th>GL CODE</th>
                    <th>EMP NAME</th>
                    <th>DESIGNATION</th>
                    <th>GRADE</th>
                    <th>CNIC</th>
                    <th>PAYROLL_DATE</th>
                    <th>BASIC</th>
                    <th>MEDICAL</th>
                    <th>HOUSE_RENT</th>
                    <th>UTILITY</th>
                    <th>ALL_NON_PRAC</th>
                    <th>ALL_ORDERLY</th>
                    <th>ALL_ENTER</th>
                    <th>ALL_SEN_POST</th>
                    <th>ALL_OTHER</th>
                    <th>ALL_PHD</th>
                    <th>ALL_DEAR</th>
                    <th>OPPORTUNITY</th>
                    <th>ACTUAL_GROSS</th>
                    <th>ALL_CONVEY</th>
                    <th>TRANSPORT_REIMBURS</th>
                    <th>ALL_TRANSP</th>
                    <th>ALL_SPECIAL_ALLOWANCE</th>
                    <th>ALL_ADDITIONAL</th>
                    <th>ALL_OTHER_FIXED_ALLOW</th>
                    <th>HOUSE_RENT_REIMBURS</th>
                    <th>ALL_MPHIL</th>
                    <th>TOTAL_CONSTANT_ALLOWANCES</th>
                    <th>GROSS</th>
                    <th>VISITING</th>
                    <th>EXAMINATION</th>
                    <th>HOUSE_OFFICERS</th>
                    <th>FCPS</th>
                    <th>TRAINEE</th>
                    <th>DAILY_WAGES</th>
                    <th>OVERTIME</th>
                    <th>TRANSPORT_ALLOWANCE</th>
                    <th>ALL_SUPP</th>
                    <th>INCREMENT_ARREARS</th>
                    <th>GRATUITY</th>
                    <th>LEAVE_ENCASHMENT</th>
                    <th>OTHER_ALLOWANCES</th>
                    <th>TOTAL_OT_REMUN_ALLOW</th>
                    <th>TOTAL_GROSS_INCLUDING_OT</th>
                    <th>DED_ITAX</th>
                    <th>PF_EMPCONT</th>
                    <th>PF_LOAN_DED</th>
                    <th>OF_OTHER_DED</th>
                    <th>HOME_APP</th>
                    <th>OTHER_LOAN_DED</th>
                    <th>ADVANCE_SAL</th>
                    <th>OTHER_SALARY_DED</th>
                    <th>LWOP</th>
                    <th>DED_PICK_DROP</th>
                    <th>EDUCATIONAL_FEE</th>
                    <th>OTHERS_DED</th>
                    <th>MEDICAL_INSUR</th>
                    <th>TOTAL_DEDUCTIONS</th>
                    <th>NET_SALARY</th>
                    <th>PAY_MONTH</th>
                    <th>PAY_YEAR</th>
                </tr>
                </thead>

                <tbody>
                <tr>
                    <td>1</td>
                    <td>EMP CODE</td>
                    <td>GL CODE</td>
                    <td>EMP NAME</td>
                    <td>DESIGNATION</td>
                    <td>GRADE</td>
                    <td>CNIC</td>
                    <td>PAYROLL_DATE</td>
                    <td>BASIC</td>
                    <td>MEDICAL</td>
                    <td>HOUSE_RENT</td>
                    <td>UTILITY</td>
                    <td>ALL_NON_PRAC</td>
                    <td>ALL_ORDERLY</td>
                    <td>ALL_ENTER</td>
                    <td>ALL_SEN_POST</td>
                    <td>ALL_OTHER</td>
                    <td>ALL_PHD</td>
                    <td>ALL_DEAR</td>
                    <td>OPPORTUNITY</td>
                    <td>ACTUAL_GROSS</td>
                    <td>ALL_CONVEY</td>
                    <td>TRANSPORT_REIMBURS</td>
                    <td>ALL_TRANSP</td>
                    <td>ALL_SPECIAL_ALLOWANCE</td>
                    <td>ALL_ADDITIONAL</td>
                    <td>ALL_OTHER_FIXED_ALLOW</td>
                    <td>HOUSE_RENT_REIMBURS</td>
                    <td>ALL_MPHIL</td>
                    <td>TOTAL_CONSTANT_ALLOWANCES</td>
                    <td>GROSS</td>
                    <td>VISITING</td>
                    <td>EXAMINATION</td>
                    <td>HOUSE_OFFICERS</td>
                    <td>FCPS</td>
                    <td>TRAINEE</td>
                    <td>DAILY_WAGES</td>
                    <td>OVERTIME</td>
                    <td>TRANSPORT_ALLOWANCE</td>
                    <td>ALL_SUPP</td>
                    <td>INCREMENT_ARREARS</td>
                    <td>GRATUITY</td>
                    <td>LEAVE_ENCASHMENT</td>
                    <td>OTHER_ALLOWANCES</td>
                    <td>TOTAL_OT_REMUN_ALLOW</td>
                    <td>TOTAL_GROSS_INCLUDING_OT</td>
                    <td>DED_ITAX</td>
                    <td>PF_EMPCONT</td>
                    <td>PF_LOAN_DED</td>
                    <td>OF_OTHER_DED</td>
                    <td>HOME_APP</td>
                    <td>OTHER_LOAN_DED</td>
                    <td>ADVANCE_SAL</td>
                    <td>OTHER_SALARY_DED</td>
                    <td>LWOP</td>
                    <td>DED_PICK_DROP</td>
                    <td>EDUCATIONAL_FEE</td>
                    <td>OTHERS_DED</td>
                    <td>MEDICAL_INSUR</td>
                    <td>TOTAL_DEDUCTIONS</td>
                    <td>NET_SALARY</td>
                    <td>PAY_MONTH</td>
                    <td>PAY_YEAR</td>
                </tr>

                {{-- @php
                    $count = 1;
                    $total_amount = 0;
                @endphp --}}

                {{-- @foreach ($pettycashvouchers as $key => $item)
                    @php
                        $total_amount += $item->total_amount;
                    @endphp

                    <tr>
                        <td> {{ $loop->iteration }}</td>
                        <td>{{ $item->pcv_no }}</td>
                        <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                        <td>{{ $item->project_name }} - {{ $item->project_code }}</td>
                        <td>{{ $item->institute_name }} - {{ $item->institute_code }}</td>
                        <td>{{ $item->items }}</td>
                        <td>{{ $item->total_amount }}</td>
                        @php
                            $count++;
                        @endphp
                    </tr>
                @endforeach --}}

                </tbody>

                {{-- <tfoot style=" color: white; background: #333F4F;">
                    <tr>
                        <th colspan="6">Total</th>
                        <th>{{ $total_amount }}</th>
                    </tr>
                </tfoot> --}}

            </table>
        </div>
    </div>
</div>



@endsection
@section('script')

    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
            // responsive table

            $('#example23').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $('#other_remuneration').on('click',function(){
            alert('waleed');
            return false;






            var leaveId = id;
            var _token = $('meta[name="csrf-token"]').attr('content');

            //Ajax Request
            $.ajax({
                url: "{{ route('delete_emp_leave') }}",
                type: "POST",
                data: {_token:_token,
                    leave_id:leaveId},
                success: function (data) {
                    alert(data);
                    /*$("#errorMsg").html(data);

                    if(data=="Leave status updated successfully")
                    {
                        $("#errorMsg").removeClass('alert alert-danger');
                        $("#errorMsg").addClass('alert alert-success');

                    } else if(data=="Error updating leave status")
                    {
                        $("#errorMsg").removeClass('alert alert-success');
                        $("#errorMsg").addClass('alert alert-danger');
                    }

                    $('.AddLeave').prop('disabled', false);*/
                }
            })
        })x``

            //Ajax Request




    </script>

@endsection
