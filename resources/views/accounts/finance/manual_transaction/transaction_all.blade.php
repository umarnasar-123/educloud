@extends('layout.finance_main')
@section('title', 'Transaction')

@section('main')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }
/* Center and style DataTable pagination */
div.dataTables_wrapper div.dataTables_paginate {
    margin-top: 15px;
    text-align: center !important;
}

.dataTables_paginate .pagination {
    justify-content: center !important;
    margin: 20px 0;
}
.dataTables_length label {
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
}

.dataTables_length select {
    width: auto;
    display: inline-block;
    margin-left: 5px;
    padding: 4px 8px;
}
.dataTables_paginate .paginate_button {
    padding: 6px 12px !important;
    margin: 2px;
    border-radius: 4px;
    background-color: #fff;
    border: 1px solid #ccc;
    color: #333f4f !important;
}

.dataTables_paginate .paginate_button.current {
    background-color: #333f4f !important;
    color: white !important;
    border: 1px solid #333f4f;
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
            font-size: 0.5rem;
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

        /* .select2 {
                                        text-align: center;
                                        width: 100% !important;
                                        min-width: 200px;
                                        max-width: 100% !important;
                                    } */

        button {
            border: 0px !important;
            /* background-color: white !important/ */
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
            font-size: 0.5rem;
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
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
            font-weight: 500
        }

        .btn-clr {
            background-color: #333f4f;
        }

        td {
    font-size: 16px !important;
    font-weight: 600;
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

        .removeDoc {
            margin: 16px !important;
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>All Transaction</h4>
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


                </div>
            </div>

        </div>
    </div>
<div class="card show_table">
    <div class="card-body">
        <h4 class="card-title"></h4>
        <h6 class="card-subtitle"></h6>
        <div class="table-responsive scrollitm-t-40">
            <table id="transactions-table" class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Print</th>
                        <th>Transaction ID</th>
                        <th>Type</th>
                        <th>Beneficiary</th>
                        <th>DEBIT</th>
                        <th>CREDIT</th>
                        <th>Form Type</th>
                        <th>Payment type</th>
                        <th>Student id</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th id="debit" style="color: white !important"></th>
                        <th id="credit" style="color: white !important"></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@endsection


@section('script')
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#transactions-table').DataTable({
      processing: true,
        serverSide: true,
        ajax: "{{ route('get.transactions') }}",
        lengthMenu: [[10, 50, 100, 250, 500, -1], [10, 50, 100, 250, 500, "All"]],
        pageLength: 10, // Default page length
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
       
        columns: [
            { 
                data: 'transaction_id',
                render: function(data, type, row) {
                    if (row.voucher_type == 'JV') {
                        return '<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/'+data+'" class="btn btn-sm btn-dark"><i class="fas fa-print"></i></a>';
                    } else if (row.voucher_type == 'INV') {
                        return '<a target="_blank" href="/pdf/vendorinvoice/'+data+'" class="btn btn-sm btn-dark"><i class="fas fa-print"></i></a>';
                    } else if (row.voucher_type == 'BP') {
                        return '<a target="_blank" href="/acc/bankpayment/pdf/'+data+'" class="btn btn-sm btn-dark"><i class="fas fa-print"></i></a>';
                    } else if (row.voucher_type == 'BR') {
                        return '<a target="_blank" href="/acc/bankreceipt/pdf/'+data+'" class="btn btn-sm btn-dark"><i class="fas fa-print"></i></a>';
                    } else {
                        return '<a target="_blank" href="/pdf/vendorinvoice/'+data+'" class="btn btn-sm btn-dark"><i class="fas fa-print"></i></a>';
                    }
                },
                orderable: false,
                searchable: false
            },
            { data: 'transaction_id', name: 't.transaction_id',  regex: false },
            { data: 'voucher_type', name: 't.voucher_type',
                orderable: false, regex: false },
            { data: 'ben_name',  regex: false,
                orderable: false },
            { data: 'dr', name: 'dr' , regex: false,
                orderable: false},
            { data: 'cr', name: 'cr', regex: false,
                orderable: false },
            { data: 'form_type', name: 't.form_type', regex: false,
                orderable: false },
            { data: 'payment_mode', name: 't.payment_mode', regex: false,
                orderable: false },
            { data: 'student_id', name: 'd.student_id' , regex: false,
                orderable: false
               },
            { 
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
            { 
                data: 'modal_content',
                name: 'modal_content',
                visible: false,
                searchable: false
            }
        ],
        
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            
            // Calculate total debit and credit
            var totalDebit = api
                .column(4, { page: 'current' })
                .data()
                .reduce(function (a, b) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                
            var totalCredit = api
                .column(5, { page: 'current' })
                .data()
                .reduce(function (a, b) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                
            // Update footer
            $(api.column(4).footer()).html(totalDebit.toFixed(2));
            $(api.column(5).footer()).html(totalCredit.toFixed(2));
        },
        initComplete: function() {
            this.api().columns().every(function(index) {
                if ([0, 4, 5, 9].includes(index)) return; // Skip action and total columns
                
                var column = this;
                var title = $(column.header()).text();
                
                // Create select element
                var select = $('<select class="select2"><option value="">' + title + '</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function() {
                        var val = $.fn.dataTable.util.escapeRegex($(this).val());
                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                    });
                
                // Add options
                column.data().unique().sort().each(function(d, j) {
                    select.append('<option value="' + d + '">' + d + '</option>');
                });
                
                $('.select2').select2({ width: '100%' });
            });
        },
        drawCallback: function() {
            // Append modal content to body after each draw
            $('body').append(this.api().column(10, {search: 'applied'}).data().toArray().join(''));
        }
    });
    
    // Make sure to destroy select2 elements when table is redrawn
    table.on('draw', function() {
        $('.select2').select2({ width: '100%' });
    });
});

// Keep all your existing helper functions (updateDoc, removeDoc, delete_transaction)
// They will work the same way as before
function updateDoc(tid) {
    let files = $('#uploadDocs_' + tid)[0].files;
    let formData = new FormData();
    formData.append('t_id', tid);

    for (let i = 0; i < files.length; i++) {
        formData.append('documents', files[i]);
    }
    
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url: "{{ url('upload_additional_docs') }}",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status) {
                updateDocList(response.docs, tid);
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.msg
                });
            } else {
                alert(response.msg);
            }
        }
    });
}

function updateDocList(docs, tid) {
    var url2 = "{{ asset('public/bank_payment/docs') }}";
    let filenameWithoutExtension = docs.split('.').slice(0, -1).join('.');
    $('#docList_' + tid).append(`
        <li id="ar${filenameWithoutExtension}">
            <a href="${url2}/${docs}" target="_blank">${docs}</a>
            <button onclick="removeDoc('${docs}',${tid})" class="btn btn-danger removeDoc" data-filename="${docs}">X</button>
        </li>
    `);
    var file = document.getElementById("uploadDocs_" + tid);
    file.value = file.defaultValue;
}

function removeDoc(filename, tid) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        url: "{{ url('remove_additional_docs') }}",
        type: 'POST',
        data: {
            t_id: tid,
            filename: filename
        },
        success: function(response) {
            if (response.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.msg
                });
                let filenameWithoutExtension = filename.split('.').slice(0, -1).join('.');
                $('#ar' + filenameWithoutExtension).css('display','none')
            } else {
                alert(response.msg);
            }
        },
        error: function(xhr, status, error) {
            console.error(error);
            alert('An error occurred while removing the document.');
        }
    });
}

function delete_transaction(id) {
    $.ajax({
        type: "GET",
        url: "{{ url('transaction/delete') }}/" + id,
        beforeSend: function() {
            $('.loader').show();
        },
        complete: function() {
            $('.loader').hide();
        },
        success: function(data) {
            if (!data.status) {
                swal.fire('error', data.msg, "error");
            }
            if (data.status) {
                swal.fire('Operation Successful', data.msg, "success");
                $('#transactions-table').DataTable().ajax.reload();
            }
        }
    });
}
</script>
@endsection
