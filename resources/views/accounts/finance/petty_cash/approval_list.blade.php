@extends('layout.finance_main')
@section('title', 'PETTY CASH REIMBURSEMENT ADVICE')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11"> --}}
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
           div#ui-datepicker-div {
            width: 350px;
        }

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .Btn {
            background: #333F4F;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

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

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;

        }

        .select2 {
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;

        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;

        }

        input#selectAllCheckbox {
            background: white;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

        }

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

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        td {
    font-size: 16px !important;
    font-weight: 600;
}
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>Petty Cash Reimbursement Listing</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
            <div class="row">
                <div class="col-md-12">
                    @if (session()->has('status'))
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif

                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="">

                <div class="card show_table">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive  scrollitm-t-40">
                            <table id="table1"
                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Bills</th>
                                        <th>PCRA No.</th>
                                        <th>Company</th>
                                        <th>Project</th>
                                        <th>Institute</th>
                                        <th>Pety Cash Account</th>
                                        <th>Item</th>
                                        <th>Total</th>
                                        <th>level 1</th>
                                        <th>level 2</th>
                                        <th>level 3</th>
                                            <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @php
                                        $count = 1;
                                        $total_amount = 0;
                                        use App\Models\User;
                                $userRights_edit_enrolment_no1 = User::userhaspermission(10438);

                                    @endphp

                                    @foreach ($pettycashreimbursements as $key => $item)
                                        @php
                                            $total_amount += $item->total_amount;
                                            $edit= 0;
                                        @endphp

                                        <tr>
                                            <td>
                                                <a target="_blank"
                                                    href="/acc/pettycash/reimbursementadvice/pdf/{{ $item->pcra_no }}">
                                                    <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#modal-{{ $item->pcra_no }}">Bills</button>

                                                <!-- Modal -->
                                                <div class="modal fade" id="modal-{{ $item->pcra_no }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="modalCenterTitle-{{ $item->pcra_no }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="modalLongTitle-{{ $item->pcra_no }}">All Bills</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                @foreach ($item->bills as $bill)
                                                                    <a target="_blank"
                                                                        href="{{ asset('public/petty_cash/voucher/' . $bill) }}">
                                                                        <h5>Bill: {{ $bill }}</h5>
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->pcra_no }}</td>
                                            <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                                            <td>{{ $item->project_name }} - {{ $item->project_code }}</td>
                                            <td>{{ $item->institute_name }} - {{ $item->institute_code }}</td>
                                            <td>{{ $item->petty_cash_account_code }}</td>
                                            <td>{{ $item->items }}</td>
                                            <td>{{ $item->total_amount }}</td>
                                            @foreach ($item->levels as $in => $val)
                                                @if ($val->status == 'approved')
                                                    <td><button class="badge badge-success">approved</button></td>
                                                      @php
                                                      if($in == 2 && $val->status == 'approved')
                                                      {
                                                        $edit = 1;

                                                      }
                                                      @endphp
                                                @elseif ($val->status == 'revert')
                                                    <td><button class="badge badge-danger">revert</button></td>
                                                @elseif ($val->status == 'pending')
                                                    <td><button class="badge badge-warning">pending</button></td>
                                                @elseif ($val->status == 'rejected')
                                                    <td><button class="badge badge-danger">reject</button></td>
                                                @elseif ($val->status == 'wait')
                                                    <td><button class="badge badge-info">wait</button></td>
                                                @endif
                                            @endforeach
                                            <td>
                                                @if ($userRights_edit_enrolment_no1)
                                                  @if($edit == 1)
                                                  <a target="_blank" href="/acc/pettycash/{{$item->pcra_no}}/3" class="badge badge-dark" >
                                                    Edit 
                                                    </a>  
                                                  @endif
                                                  @endif
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                        </tr>
                                    @endforeach

                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                let selectedFile = [];

                function handleFileSelect(rowIndex) {
                    const fileInput = document.getElementById(`file${rowIndex}`);
                    selectedFile[rowIndex] = fileInput.files[0];
                }

                function viewBills(rowIndex) {
                    const modal = document.getElementById('fileModal');
                    const fileViewer = document.getElementById('fileViewer');

                    const fileName = selectedFile[rowIndex];

                    const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
                    const fileUrl = `${baseUrl}/${fileName}`;

                    if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                        // Open image in modal
                        fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

                        modal.style.display = 'block';
                    } else if (fileName.endsWith('.pdf')) {
                        // Open image in modal

                        window.open(fileUrl, '_blank');

                    } else {
                        fileViewer.innerHTML = `<h3>no file attached</h3>`;

                        modal.style.display = 'block';
                    }
                    //     // Handle other file types or show an error message
                    //     console.error("Unsupported file type");
                    // }
                }

                // Display image in modal
                function getAll() {
                    if (selectedFile.length !== 0) {
                        $.ajax({
                            type: 'POST',
                            url: '/acc/pettycash/mergepdf',
                            data: {
                                files: selectedFile
                            },
                            success: function(data) {
                                if (data?.status == false) {
                                    fileViewer.innerHTML = `unexpected Exception `;

                                    modal.style.display = 'block';
                                }
                                if (data?.status == true) {

                                    const baseUrl = "{{ asset('/public/petty_cash/voucher') }}" || 0;
                                    const fileUrl = `${baseUrl}/${data.path}` || '1.dd';

                                    window.open(fileUrl, '_blank');
                                }
                            }
                        })
                    }
                }

                function closeModal() {
                    const modal = document.getElementById('fileModal');

                    // Close modal
                    modal.style.display = 'none';
                }
            </script>
            <script>
                function getTotal(selected = 0, index = 0) {

                    if (index) {
                        rowIndex = index
                    } else {
                        var selectedValue = selected.value;

                        var rowIndex = selected.name.match(/\d+/)[0];
                    }

                    qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()

                    budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()

                    if (qty && budget) {
                        total = parseInt(qty) * parseInt(budget)

                        $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                        calculateTotalBudget()
                    }
                }

                function calculateTotalBudget() {
                    var totalBudget = 0;

                    // Iterate through each row in the table body
                    $('#myDataTable tbody tr').each(function() {
                        // Get the quantity and per quantity budget values for the current row
                        // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                        var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]')
                            .val()) || 0;

                        // Calculate the row's total budget and add it to the overall total
                        var rowTotal = Budget;
                        totalBudget += rowTotal;
                    });
                    console.log(totalBudget, "total");
                    // Update the total budget in the table footer
                    // $('#totalInput1').text(totalBudget.toFixed(2));
                    $('#total').html(totalBudget.toFixed(2));
                    $('#total_amount').val(totalBudget.toFixed(2))
                    $('#amount').val(totalBudget.toFixed(2))
                }
            </script>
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

            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

            <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

            {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}

<script>
     $('#table1').DataTable({
                ordering: true,
               
            });
</script>
        @endsection
