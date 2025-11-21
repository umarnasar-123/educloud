<div class="card show_table">
    <div class="card-body">
        <h4 class="card-title"></h4>
        <h6 class="card-subtitle"></h6>
        @extends('layout.finance_main')
        @section('title', 'Approval of Manual FA')

        @section('main')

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
            </style>

            <div class="card">


                <div class="card-body">
                    <div>
                        <div class="form-head mb-2 text-center">
                            <div class="white-box p-1">
                                <h4>ACCOUNTING MANAGEMENT SYSTEM</h4>
                                <h4>HAMDARD UNIVERSITY</h4>
                                <h4>APPROVAL OF MANUAL FINANCIAL ADVICE</h4>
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

                <button onclick="approval('approved')" class="btn btn-success">Approved</button>
                <button onclick="approval('reject')" class="btn btn-danger">Reject</button>

                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive  scrollitm-t-40">

                    <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">

                        <thead>
                            <tr>
                                <th></th>
                                <th>Prepared by</th>

                                <th>Print</th>
                                <th>All Docs</th>
                                <th>FA No.</th>
                                <th>Company</th>

                                <th>Vendor Name</th>
                                {{-- <th>Total</th> --}}
                                <th>Previous Level Status</th>
                                <th>level</th>
                                <th>Current Level Status</th>


                                {{-- <th>R. Advice</th> --}}
                                {{-- <th>Action</th> --}}

                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $count = 1;
                                $total_amount = 0;
                            @endphp

                            @foreach ($list as $key => $item)
                                @php
                                    $total_amount += $item->total_of_total_purchase_amount;
                                    $files = explode(',', $item->file);
                                @endphp

                                <tr> 
                                  
                                    
                                    <th style="text-align:center;"> 
  @if (isset($item->level_id) && $item->signing_status == 'pending')
                                           
                                        <input type="checkbox" class="checkbox"
                                            value="{{ $item->fa_no }}" data-step="{{ $item->step }}">
                                    
                                        @endif
                                        </th>
                                            
                                            <td>{{ DB::table('employees')->where('emp_id', $item->created_by)->pluck('emp_name')->first() }}
                                            </td>
                                    <td>
                                        <a href="/pdf/financialadvice/{{ $item->fa_no }}" target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>
                                    <td>
                  

                                        @foreach ($files as $index => $f)
                                        <a href="/public/financial_advice/{{ $f }}" target="_blank">
                                            <i style="color: red" class="fas fa-file mr-4">{{$index + 1}}</i>
                                        </a> 
                                        @endforeach
                                     
                                    </td>
                                    <td>{{ $item->fa_no }}</td>
                                    <td>{{ $item->company_code }}</td>

                                    <td>{{ $item->vendor_company_name }}</td>
                                    {{-- <td>{{ $item->total_amount }}</td> --}}
                                    <td>
                                        @if (isset($item->last_status))
                                            <a href="#" class="badge badge-success">{{ $item->last_status }} by
                                                <br>{{ $item->last_emp_name }} </a>
                                        @endif
                                    </td>
                                    <td>{{ $item->step }}</td>
                                    <td>
                                        @if (isset($item->level_id) && $item->signing_status == 'pending')
                                            <a href="#" class="badge badge-warning">{{ $item->signing_status }}
                                            </a>
                                        @endif
                                        @if (isset($item->level_id) && $item->signing_status == 'approved')
                                            <a href="#" class="badge badge-success">{{ $item->signing_status }}
                                            </a>
                                        @endif
                                    </td>
                                   



                                    {{-- <td>@if ($item->is_advice == 0)
                                                    <a href="#" class="badge badge-danger" >Not Adviced</a>
                                                    @else
                                                    <a href="#" class="badge badge-success" >Adviced</a>
            
                                                @endif</td> --}}
                                    @php
                                        $count++;
                                    @endphp

                                </tr>
                            @endforeach

                        </tbody>

                        <tfoot style=" color: white; background: #333F4F;">
                            <tr>
                                <th colspan="10"></th>

                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
<script>
    
    function approval(action) {
                // alert('hi')
                var checkedItems = [];
                $('.checkbox:checked').each(function() {
                    checkedItems.push({
                        value: $(this).val(),
                        step: $(this).data('step')
                    });
                });
                console.log(checkedItems.length)
                if (checkedItems.length > 0) {
                    // alert('hi')
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: 'POST',
                        url: '/acc/fa/change/multiple/status',
                        data: {
                            item: checkedItems,
                            action: action
                        },

                        beforeSend: function() {
                            $('.loader').show();
                        },

                        complete: function() {
                            $('.loader').hide();
                        },

                        success: function(data) {


                            window.location.reload(true);


                        }
                    })
                } else {
                    alert('Please select atleast one record to approve');
                }
                // console.log('Action:', action);
                // console.log('Checked Values:', checkedValues);
            }
</script>

@section('script')
    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
            <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script> --}}
    <!-- start - This is for export functionality only -->
    {{-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}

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
                ], // Change the 0 to the index of the column you want to sort by
                // Uncomment and configure buttons if needed
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });


        });
    </script>


@endsection

</div>
</div>

@endsection


@section('script')
{{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script> --}}
<!-- start - This is for export functionality only -->
{{-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}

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
            ], // Change the 0 to the index of the column you want to sort by
            // Uncomment and configure buttons if needed
            // dom: 'Bfrtip',
            // buttons: [
            //     'copy', 'csv', 'excel', 'pdf', 'print'
            // ]
        });

    });
</script>


@endsection
