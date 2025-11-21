<div class="card show_table">
    <div class="card-body">
        <h4 class="card-title"></h4>
        <h6 class="card-subtitle"></h6>
        @extends('layout.finance_main')
        @section('title', 'Approval Of Advance Reimbursement')

        @section('main')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <style>
                .swal2-popup {
                    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                    border: 2px solid #2a3f54;
                }

                .swal2-title {
                    color: #2a3f54 !important;
                }

                .swal2-success {
                    border-color: #28a745 !important;
                    color: #28a745 !important;
                }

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

                .badge {
                    font-size: 15px;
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

                /* File Icons */
                .file-icon {
                    font-size: 1.25rem;
                    transition: transform 0.2s ease;
                }

                .file-icon:hover {
                    transform: translateY(-2px);
                    color: #2a3f54 !important;
                }

                /* Checkbox Styling */
                .erp-checkbox {
                    width: 18px;
                    height: 18px;
                    border: 2px solid #2a3f54;
                    cursor: pointer;
                    transition: all 0.2s ease;
                }

                .erp-checkbox:checked {
                    background-color: #2a3f54;
                    border-color: #2a3f54;
                }

                .erp-empty-state {
                    padding: 4rem 1rem;
                    text-align: center;
                    background: #f8f9fc;
                    border-radius: 0.35rem;
                    margin: 1rem 0;
                }

                .erp-empty-state-icon {
                    font-size: 3rem;
                    color: #b8bfca;
                    margin-bottom: 1rem;
                }

                .erp-empty-state h4 {
                    color: #2a3f54;
                    font-weight: 600;
                    margin-bottom: 0.5rem;
                }

                .erp-empty-state p {
                    color: #6c757d;
                    margin-bottom: 0;
                }

                .badge-approved {
                    background: #d4edda;
                    color: #155724;
                }

                .badge-pending {
                    background: #fff3cd;
                    color: #856404;
                }

                .badge-rejected {
                    background: #f8d7da;
                    color: #721c24;
                }

                .erp-table {
                    border-collapse: separate;
                    border-spacing: 0;
                    width: 100%;
                }

                .erp-table thead th {
                    background: #2a3f54 !important;
                    color: #fff;
                    position: sticky;
                    top: 0;
                    vertical-align: middle;
                    padding: 1rem;
                    font-weight: 600;
                    border-bottom: none;
                }

                .erp-table tbody td {
                    vertical-align: middle;
                    padding: 0.75rem;
                    border-color: #e3e6f0 !important;
                    background: #fff;
                    transition: all 0.2s ease;
                }

                .erp-table tbody tr:hover td {
                    background: #f8f9fc;
                    transform: scale(1.02);
                }

                /* Scrollbar Styling */
                ::-webkit-scrollbar {
                    width: 8px;
                    height: 8px;
                }

                ::-webkit-scrollbar-track {
                    background: #f1f1f1;
                }

                ::-webkit-scrollbar-thumb {
                    background: #b8bfca;
                    border-radius: 4px;
                }

                ::-webkit-scrollbar-thumb:hover {
                    background: #2a3f54;
                }

                .erp-header {
                    background: #2a3f54;
                    color: #fff;
                    padding: 1.25rem;
                    border-radius: 0.35rem 0.35rem 0 0;
                    border-bottom: 3px solid #17a2b8;
                }

                .erp-title {
                    font-weight: 600;
                    letter-spacing: 0.5px;
                    margin: 0;
                    font-size: 1.5rem;
                }
            </style>

            <div class="card erp-container">


                <div class="card-body erp-card">
                    <div>
                        <div class="form-head mb-2 text-center">
                            <div class="white-box p-1">
                                <h4>ACCOUNTING MANAGEMENT SYSTEM</h4>
                                <h4>HAMDARD UNIVERSITY</h4>
                                <h4>APPROVAL OF ADVANCE REIMBURSEMENT</h4>
                            </div>
                        </div>
                    </div>

                    {{-- container --}}
                    <div class="row">
                        <div class="col-md-12">
                            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                                </symbol>
                                <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                                </symbol>
                                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                </symbol>
                            </svg>

                            @if (session()->has('success'))
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                                        aria-label="Success:">
                                        <use xlink:href="#check-circle-fill" />
                                    </svg>
                                    {{ session()->get('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                                    height="16px" role="img" aria-label="Danger:">
                                                    <use xlink:href="#exclamation-triangle-fill" />
                                                </svg>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <div class="card show_table">

            <div class="card-body">

                <button onclick="approval('approved')" class="btn btn-success"><i
                        class="fas fa-check-circle mr-2"></i>Approved</button>
                <button onclick="approval('reject')" class="btn btn-danger"><i
                        class="fas fa-times-circle mr-2"></i>Reject</button>

                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    @if (collect($list)->isNotEmpty())
                        <table class="erp-table table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" id="selectAll" class="erp-checkbox">
                                    </th>
                                    <th>Prepared By</th>
                                    <th>Documents</th>
                                    <th>RFR No.</th>
                                    <th>Company</th>
                                    <th>Expense Account</th>
                                    <th>Amount (PKR):</th>
                                    {{-- <th>Previous Status</th> --}}
                                    <th>Current Level</th>
                                    <th>Current Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list as $item)
                                    @php
                                        $files = json_decode($item->file, true); // true returns an associative array
                                    @endphp

                                    <tr>
                                        <td>
                                            <input type="checkbox" class="erp-checkbox checkbox" value="{{ $item->rfr_no }}"
                                                data-step="{{ $item->step }}">
                                        </td>
                                        <td>{{ DB::table('employees')->where('emp_id', $item->created_by)->pluck('emp_name')->first() }}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                @foreach ($files as $index => $file)
                                                    <a href="{{ url('public/advance_reimbursement/docs/' . $file) }}"
                                                        target="_blank" class="text-danger" data-toggle="tooltip"
                                                        title="Document {{ $index + 1 }}">
                                                        <i class="far fa-file-pdf file-icon"></i>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>{{ $item->rfr_no }}</td>
                                        <td>{{ $item->company_code }}</td>
                                        <td>{{ $item->gl_acc }}</td>
                                        <td>{{ number_format($item->amount, 2) }}</td>
                                        {{-- <td>
                                        @if ($item->last_status)
                                            <span class="status-badge badge-pending">
                                                {{ $item->last_status }}
                                            </span>
                                        @endif
                                    </td> --}}
                                        <td>Level {{ $item->step }}</td>
                                        <td>
                                            <span
                                                class="status-badge 
                                    {{ $item->signing_status === 'approved'
                                        ? 'badge-approved'
                                        : ($item->signing_status === 'reject'
                                            ? 'badge-rejected'
                                            : 'badge-pending') }}">
                                                {{ $item->signing_status ?? 'pending' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="erp-empty-state">
                            <i class="fas fa-database erp-empty-state-icon"></i>
                            <h4>No Pending Requests Found</h4>
                            <p>There are currently no advance reimbursement requests requiring your approval.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('selectAll').addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('.checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = e.target.checked);
        });

        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

        function approval(action) {
            const checkedItems = $('.checkbox:checked').map(function() {
                return {
                    value: $(this).val(),
                    step: $(this).data('step')
                };
            }).get();

            if (checkedItems.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Selection Required',
                    text: 'Please select at least one record to process',
                    confirmButtonColor: '#2a3f54'
                });
                return;
            }

            Swal.fire({
                title: `Confirm ${action.charAt(0).toUpperCase() + action.slice(1)}`,
                text: `You are about to ${action} ${checkedItems.length} request(s)`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545',
                confirmButtonText: `Yes, ${action} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    processApproval(action, checkedItems);
                }
            });
        }

        async function processApproval(action, items) {
            const swalOptions = {
                title: 'Processing...',
                html: 'Please wait while we update the records',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            };

            Swal.fire(swalOptions);

            try {
                const response = await $.ajax({
                    method: 'POST',
                    url: '/acc/advancereimbursement/approval/status',
                    data: {
                        item: items,
                        action: action
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: `${items.length} request(s) ${action} successfully`,
                    confirmButtonColor: '#2a3f54'
                }).then(() => window.location.reload());
            } catch (error) {
                console.error('Approval Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Processing Failed',
                    text: error.responseJSON?.message || 'An error occurred while processing your request',
                    confirmButtonColor: '#dc3545'
                });
            }
        }
    </script>

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                responsive: false,
                order: [
                    [0, 'desc']
                ],
            });
        });
    </script>
@endsection
</div>
</div>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- select2 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>
<script>
    $(document).ready(function() {

        $('#example23').DataTable({
            responsive: false,
            order: [
                [0, 'desc']
            ],
        });

    });
</script>
@endsection
