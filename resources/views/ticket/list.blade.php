@extends('layout.main')
@section('title', 'Compalint Tickets')
@section('main')
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.4/css/dataTables.dateTime.min.css">
    <style>
.ticket-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

#select-all {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

#transfer-selected {
    margin-bottom: 15px;
}

.select2-container {
    width: 100% !important;
}
</style>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .page-wrapper {

            background-color: #f4f4f4;
        }

        .container {
            width: 100%;
            /* margin: 20px auto; */
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .tabs {
            margin-top: 10px;
            display: flex;
            justify-content: space-evenly;
            border-bottom: 2px solid #ccc;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .tab:hover {
            background-color: #f1f1f1;
        }

        .tab.active {
            font-weight: bold;
            border-bottom: 3px solid #399a3b;
            background-color: #e9ecef;
        }

        .ticket-list {
            display: none;
            margin-top: 20px;
        }

        .ticket-list.active {
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #399a3b;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        .card1 {
            background: #fff;
            border-radius: 12px;
            margin: 2px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 198px;
            text-align: center;
            padding: 18px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card1:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card1 .icon {
            font-size: 30px;
            color: #4CAF50;
            margin-bottom: 10px;
        }

        .card1 .title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .card1 .number {
            font-size: 20px;
            font-weight: bold;
            color: #008000;
        }
    </style>
    <div>
        <h2 style="    text-align: center;
    font-weight: 700; margin:5px"><span
                style="color: #4CAF50;text-align:center">Ticket Statistics</span></h2>
        <div class="row">
            <div class="col-md-2 card1">
                <div class="icon">🎫</div>
                <a href="{{route('tickets.exportAll')}}" class="title">Total Tickets</a>
                <div class="number">{{ count($pending_tickets) + count($resolved_tickets) }}</div>
            </div>
            <div class="col-md-2 card1 active " onclick="showTab('pending')">
                <div class="icon">⏳</div>
                <div class="title">Pending Tickets</div>
                <div class="number">{{ count($pending_tickets) }}</div>
            </div>
            <div class="col-md-2 card1" onclick="showTab('inprogress')">
                <div class="icon">🚧</div>
                <div class="title">In Progress Tickets</div>
                <div class="number">{{ count($progress_tickets) }}</div>
            </div>
            <div class="col-md-2 card1" onclick="showTab('resolved')">
                <div class="icon">✅</div>
                <div class="title">Resolved Tickets</div>
                <div class="number">{{ count($resolved_tickets) }}</div>
            </div>

        </div>



<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Transfer tickets to employee</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          @php
                    $employees = DB::table('employees')
                    ->join('emp_designation','emp_designation.designation_id','=','employees.designation_id')
                    ->where('emp_status', 'Active')->get();
                @endphp

                <select id="transfer-employee" class="form-select select2" data-control="select2">
                    <option value="">Select Employee</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->emp_id }}">{{ $emp->emp_name }} - {{ $emp->emp_id }} ({{ $emp->designation }})</option>
                    @endforeach
                </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary msger-send-btn">Transfer</button>
      </div>
    </div>
  </div>
</div>
        <div id="pending" class="ticket-list active myDataTable">
            <h3>Pending Tickets</h3>

            <!-- Add Date Range Filter Inputs -->
            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <td> from date:</td>
                        <td>
                            <input type="text" id="min" name="min">
                            <button type="button" class="clear-btn" data-target="#min">&times;</button>
                        </td>
                    </tr>
                    <tr>
                        <td> to date:</td>
                        <td>
                            <input type="text" id="max" name="max">
                            <button type="button" class="clear-btn" data-target="#max">&times;</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Transfer selected
</button>
                 {{-- <button id="transfer-selected" class="btn btn-primary mb-3" style="display:none;">Transfer Selected</button> --}}

            <div class="table-responsive  scrollitm-t-40">
                <table id="example23">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Chat</th>
                            <th>Ticket ID</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Description</th>
                            <th>Department</th>
                            <th>Class Code </th>
                            <th>Priority</th>

                            <th>Date</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pending_tickets as $data)
                            <tr>
                                 <td><input type="checkbox" class="ticket-checkbox" value="{{ $data['ticket_no'] }}"></td>  
                                <td> <a target="_blank" class="btn btn-success"
                                        href="{{ url('ticket/chat/' . encrypt($data['ticket_no'])) }}">Chat</a></td>


                                <td>{{ $data['ticket_no'] }}</td>
                                <td>{{ $data['student_id'] }}</td>

                                <td>{{ $data['student_name'] }}</td>
                                <td>
                                    @if (Str::wordCount($data['description']) > 50)
                                        <span
                                            class="short-description">{{ Str::words($data['description'], 50, '...') }}</span>
                                        <span class="full-description d-none">{{ $data['description'] }}</span>
                                        <a href="javascript:void(0);" class="read-more">Read More</a>
                                        <a href="javascript:void(0);" class="read-less d-none">Read Less</a>
                                    @else
                                        {{ $data['description'] }}
                                    @endif
                                </td>
                                <td>{{ $data['department'] }}</td>
                                <td>{{ $data['class_code'] }}</td>
                                <td>{{ $data['ticket_priority'] }} </td>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data['ticket_date'])->format('d-M-y') }}
                                </td>
                                <td>{{ $data['ticket_time'] }}</td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

        {{-- <div id="transfer" class="ticket-list myDataTable1">
            <h3>Transfer Tickets</h3>
            <table id="myDataTable1">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Transferred To</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div> --}}
        <div id="inprogress" class="ticket-list myDataTable1">
            <h3>In Progress Tickets</h3>
            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <td>From date:</td>
                        <td>
                            <input type="text" id="min-inprogress" name="min-inprogress">
                            <button type="button" class="clear-btn" data-target="#min-inprogress">&times;</button>
                        </td>
                    </tr>
                    <tr>
                        <td>To date:</td>
                        <td>
                            <input type="text" id="max-inprogress" name="max-inprogress">
                            <button type="button" class="clear-btn" data-target="#max-inprogress">&times;</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="table-responsive  scrollitm-t-40">
                <table id="myDataTable1">
                    <thead>
                        <tr>
                            <th>Chat</th>
                            <th>Ticket ID</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Description</th>
                            <th>Department</th>
                            <th>Class Code </th>
                            <th>Priority</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Transfer Date</th>
                            <th>Transfer Time</th>
                            <th>Transfer to</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($progress_tickets as $data)
                            <tr>
                                <td> <a target="_blank" class="btn btn-success"
                                        href="{{ url('ticket/chat/' . encrypt($data['ticket_no'])) }}">Chat</a></td>


                                <td>{{ $data['ticket_no'] }}</td>
                                <td>{{ $data['student_id'] }}</td>

                                <td>{{ $data['student_name'] }}</td>
                                <td>
                                    @if (Str::wordCount($data['description']) > 25)
                                        <span
                                            class="short-description">{{ Str::words($data['description'], 50, '...') }}</span>
                                        <span class="full-description d-none">{{ $data['description'] }}</span>
                                        <a href="javascript:void(0);" class="read-more">Read More</a>
                                        <a href="javascript:void(0);" class="read-less d-none">Read Less</a>
                                    @else
                                        {{ $data['description'] }}
                                    @endif
                                </td>
                                <td>{{ $data['department'] }}</td>
                                <td>{{ $data['class_code'] }}</td>
                                <td>{{ $data['ticket_priority'] }} </td>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data['ticket_date'])->format('d-M-y') }}
                                </td>
                                <td>{{ $data['ticket_time'] }}</td>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data['t_ticket_date'])->format('j-M-y') }}
                                </td>
                                <td>{{ $data['t_ticket_time'] }}</td>
                                <td>{{ isset($data['complaint_category']) ? $data['complaint_category'] : $data['assign_to'] }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div id="resolved" class="ticket-list ">
            <h3>Resolved Tickets</h3>
            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <td>From date:</td>
                        <td>
                            <input type="text" id="min-resolved" name="min-resolved">
                            <button type="button" class="clear-btn" data-target="#min-resolved">&times;</button>
                        </td>
                    </tr>
                    <tr>
                        <td>To date:</td>
                        <td>
                            <input type="text" id="max-resolved" name="max-resolved">
                            <button type="button" class="clear-btn" data-target="#max-resolved">&times;</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table id="myDataTable2">
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Ticket ID</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Description</th>
                        <th>Class Code ID</th>
                        <th>Created</th>
                        <th>Resoved Date</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($resolved_tickets as $data)
                        <tr>
                            <td> <a target="_blank" class="btn btn-success"
                                    href="{{ url('ticket/chat/' . encrypt($data->ticket_no)) }}">Chat</a></td>


                            <td>{{ $data->ticket_no }}</td>
                            <td>{{ $data->student_id }}</td>

                            <td>{{ $data->student_name }}</td>
                            <td>
                                @if (Str::wordCount($data->description) > 50)
                                    <span class="short-description">{{ Str::words($data->description, 50, '...') }}</span>
                                    <span class="full-description d-none">{{ $data->description }}</span>
                                    <a href="javascript:void(0);" class="read-more">Read More</a>
                                    <a href="javascript:void(0);" class="read-less d-none">Read Less</a>
                                @else
                                    {{ $data->description }}
                                @endif
                            </td>
                            <td>{{ $data->class_code_id }}</td>

                            <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->ticket_date)->format('d-M-y') }}
                                ({{ $data->ticket_time }})
                            </td>
                            <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->processing_date)->format('d-M-y') }}
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.read-more').forEach(button => {
                button.addEventListener('click', function() {
                    const row = this.closest('td');
                    row.querySelector('.short-description').classList.add('d-none');
                    row.querySelector('.full-description').classList.remove('d-none');
                    this.classList.add('d-none');
                    row.querySelector('.read-less').classList.remove('d-none');
                });
            });

            document.querySelectorAll('.read-less').forEach(button => {
                button.addEventListener('click', function() {
                    const row = this.closest('td');
                    row.querySelector('.short-description').classList.remove('d-none');
                    row.querySelector('.full-description').classList.add('d-none');
                    this.classList.add('d-none');
                    row.querySelector('.read-more').classList.remove('d-none');
                });
            });
        });
    </script>
    <script>
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.card1');
            const ticketLists = document.querySelectorAll('.ticket-list');

            tabs.forEach(tab => tab.classList.remove('active'));
            ticketLists.forEach(list => list.classList.remove('active'));

            document.querySelector(`#${tabName}`).classList.add('active');
            document.querySelector(`.tab[onclick="showTab('${tabName}')"]`).classList.add('active');
        }
    </script>
@endsection
@section('script')


    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.4/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        width: '100%',
        dropdownParent: $('#exampleModal') // Important for Select2 in modals
    });

    // Handle select all checkbox
    $('#select-all').change(function() {
        $('.ticket-checkbox').prop('checked', this.checked);
        toggleTransferButton();
    });

    // Handle individual checkbox changes
    $(document).on('change', '.ticket-checkbox', function() {
        if (!this.checked) {
            $('#select-all').prop('checked', false);
        } else {
            // If all are checked, check the "select all" box
            if ($('.ticket-checkbox:checked').length === $('.ticket-checkbox').length) {
                $('#select-all').prop('checked', true);
            }
        }
        toggleTransferButton();
    });

    // Show/hide transfer button based on selections
    function toggleTransferButton() {
        const anyChecked = $('.ticket-checkbox:checked').length > 0;
        $('#transfer-selected').toggle(anyChecked);
    }

    // Open transfer modal
    // $('#transfer-selected').click(function() {
    //     // Reset the select2 in case it was used before
    //     $('#transfer-employee').val('').trigger('change');
    //     $('#transferModal').modal('show');
    // });

    // Handle transfer confirmation
    $('.msger-send-btn').click(function() {
        const selectedTickets = [];
        $('.ticket-checkbox:checked').each(function() {
            selectedTickets.push($(this).val());
        });

        const employeeId = $('#transfer-employee').val();
        
        if (!employeeId) {
            Swal.fire({
                title: 'Error!',
                text: 'Please select an employee to transfer to',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Show loading state
        const $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Transferring...');

        // Send AJAX request
        $.ajax({
            url: '{{ route("tickets.transfer") }}',
            type: 'POST',
            data: {
                ticket_nos: selectedTickets,
                emp_id: employeeId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                   $btn.prop('disabled', false).text('Transfer');

                    Swal.fire({
                        title: 'Success!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                   $btn.prop('disabled', false).text('Transfer Again');
                let errorMessage = 'An error occurred during transfer';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
             
                $('#exampleModal').modal('hide');
            }
        });
    });
});
</script>
    <script>
        $(document).ready(function() {
            let minDate, maxDate;

            // Custom filtering function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var min = minDate.val() ? moment(minDate.val(), 'DD-MMM-YY').startOf('day') : null;
                var max = maxDate.val() ? moment(maxDate.val(), 'DD-MMM-YY').endOf('day') : null;
                let date = moment(data[8], "DD-MMM-YY").toDate(); // Adjust this index as needed
                


                if (
                    (min === null && max === null) ||
                    (min === null && date <= max) ||
                    (min <= date && max === null) ||
                    (min <= date && date <= max)
                ) {
                    console.log(true, 'true')

                    return true;
                }
                console.log(false, 'false')

                return false;
            });

            // Create date inputs
            minDate = new DateTime('#min', {
                format: 'DD-MMM-YY'
            });
            maxDate = new DateTime('#max', {
                format: 'DD-MMM-YY'
            });

            // DataTables initialization
            const table = $('#example23').DataTable({
                ordering: false,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'csv',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5, 6, 7],
                            format: {
                                header: function(data, columnIdx) {
                                    const headers = [
                                        "Ticket ID", "Student ID", "Student Name",
                                        "Description", "Department", "Class Code", "Priority",
                                        "Date", "Time"
                                    ];
                                    return headers[columnIdx];

                                }
                            }
                        }
                    },
                    {
                        text: 'Export PDF',
                        action: function(e, dt, button, config) {
                            // Get the min and max date values
                            const minDate = $('#min').val();
                            const maxDate = $('#max').val();
                            if (minDate && maxDate) {


                                // Construct the URL for your custom route
                                const url =
                                    `{{ route('payment_report_pdf') }}?min=${minDate}&max=${maxDate}`;

                                // Open the PDF in a new tab
                                window.open(url, '_blank');

                            } else {
                                swal.fire('error',
                                    'Select date range to print pdf', "error");
                            }
                        }
                    }

                ],
                order: [
                    [0, 'desc']
                ],
                language: {
                    searchBuilder: {
                        title: {
                            0: 'Filter',
                            _: 'Filter (%d)'
                        }
                    }
                },
            });

            // Refilter the table
            document.querySelectorAll('#min, #max').forEach((el) => {
                el.addEventListener('change', () => table.draw());
            });

            // Clear button functionality
            $('.clear-btn').on('click', function() {
                const targetInput = $(this).data('target');
                $(targetInput).val('').trigger('change'); // Clear the input and trigger change event

                // Reset the min and max variables to allow all data
                minDate.val(''); // Reset the min date
                maxDate.val(''); // Reset the max date

                // Redraw the table to show all data
                table.draw();
            });



            //in progress_tickets
            
            let minInProgress, maxInProgress, minResolved, maxResolved;

// Custom filter function
function filterByDate(min, max, date, format = 'DD-MMM-YY') {
    const minDate = min.val() ? moment(min.val(), format).startOf('day') : null;
    const maxDate = max.val() ? moment(max.val(), format).endOf('day') : null;
    let rowDate = moment(date, format).toDate();

    return (
        (minDate === null && maxDate === null) ||
        (minDate === null && rowDate <= maxDate) ||
        (minDate <= rowDate && maxDate === null) ||
        (minDate <= rowDate && rowDate <= maxDate)
    );
}

// Date filtering for "In Progress" table
$.fn.dataTable.ext.search.push(function(settings, data) {
    if (settings.nTable.id !== 'myDataTable1') return true;
    return filterByDate(minInProgress, maxInProgress, data[10]);
});

// Date filtering for "Resolved" table
$.fn.dataTable.ext.search.push(function(settings, data) {
    if (settings.nTable.id !== 'myDataTable2') return true;
    return filterByDate(minResolved, maxResolved, data[7]);
});

// Initialize date inputs
minInProgress = new DateTime('#min-inprogress', { format: 'DD-MMM-YY' });
maxInProgress = new DateTime('#max-inprogress', { format: 'DD-MMM-YY' });

minResolved = new DateTime('#min-resolved', { format: 'DD-MMM-YY' });
maxResolved = new DateTime('#max-resolved', { format: 'DD-MMM-YY' });

// Initialize DataTables
const tableInProgress = $('#myDataTable1').DataTable({
    ordering: false,
    dom: 'Bfrtip',
    buttons: [{
        extend: 'csv',
        exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7, 8] }
    }]
});

const tableResolved = $('#myDataTable2').DataTable({
    ordering: false,
    dom: 'Bfrtip',
    buttons: [{
        extend: 'csv',
        exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] }
    }]
});

// Re-draw table on date change
$('#min-inprogress, #max-inprogress').on('change', function() {
    tableInProgress.draw();
});

$('#min-resolved, #max-resolved').on('change', function() {
    tableResolved.draw();
});



        })
    </script>
@endsection
