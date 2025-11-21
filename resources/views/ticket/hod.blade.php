@extends('layout.main')
@section('title', 'Agent Tickets')
@section('main')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .page-wrapper{

            background-color: #f4f4f4;
        }
        .spinning-clock {
    animation: spin 2s linear infinite;
    color: orange;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
        .container {
            width:  100%;
            /* margin: 20px auto; */
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .tabs {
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
        th, td {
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
    </style>
    <div >
        <div class="tabs">
            <div class="tab active" onclick="showTab('pending')">Pending Tickets</div>
            <div class="tab" onclick="showTab('in_progress')">Transfered Tickets</div>

            <div class="tab" onclick="showTab('transfer')">Approval Tickets</div>
            <div class="tab" onclick="showTab('resolved')">Resolved Tickets</div>
        </div>
    
        <div id="pending" class="ticket-list active myDataTable">
            <h3>Pending Tickets</h3>
            <div class="table-responsive  scrollitm-t-40">
            <table id="myDataTable">
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Ticket ID</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Description</th>
                     <th>Ticket Transfered</th>
                        <th>Created</th>
                        <th>Days</th>
                        <th>Complaint status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pending_tickets as $data)
                    <tr>
                        <td> <a target="_blank" class="btn btn-success" href="{{ url('ticket/chat/' . encrypt($data['ticket_no'])) }}">Chat</a></td>


                       <td>{{$data['ticket_no']}}</td>
                       <td>{{$data['student_id']}}</td>

                       <td>{{$data['student_name']}}</td>
                       <td>
                        @if (Str::wordCount($data['description']) > 50)
                            <span class="short-description">{{ Str::words($data['description'], 50, '...') }}</span>
                            <span class="full-description d-none">{{ $data['description'] }}</span>
                            <a href="javascript:void(0);" class="read-more">Read More</a>
                            <a href="javascript:void(0);" class="read-less d-none">Read Less</a>
                        @else
                            {{ $data['description']}}
                        @endif
                    </td>
                   <td> <a class="btn btn-info" href="#">{{$data['ticket_sending_status']}}</a></td>
                       <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data['ticket_date'])->format('j-M-y')}} ({{$data['ticket_time']}})</td>

                       <td>
                        <span ></span>
                        {{ $data['delay_days'] }} Days
                    </td>
                    <td>
                        @if($data['delay_days']> 2)
                          <a class="btn btn-danger" href="">Delayed</a>  
                        @else
                          <a class="btn btn-warning" href="">In Process </a>  
                        @endif
                    </td>
                    </tr>    
                    @endforeach
                    
                </tbody>
            </table>
            </div>
        </div>
        <div id="in_progress" class="ticket-list  myDataTable3">
            <h3>Transfered Tickets</h3>
            <div class="table-responsive  scrollitm-t-40">
            <table id="myDataTable3">
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Ticket ID</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Description</th>
                        <th>Ticket Transfered to</th>
                        <th>Created</th>
                        <th>Transfer Days</th>
                        <th>Complaint status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($in_progress_tickets as $data)
                    <tr>
                        <td> <a target="_blank" class="btn btn-success" href="{{ url('ticket/chat/' . encrypt($data['ticket_no'])) }}">Chat</a></td>


                       <td>{{$data['ticket_no']}}</td>
                       <td>{{$data['student_id']}}</td>

                       <td>{{$data['student_name']}}</td>
                       <td>
                        @if (Str::wordCount($data['description']) > 50)
                            <span class="short-description">{{ Str::words($data['description'], 50, '...') }}</span>
                            <span class="full-description d-none">{{ $data['description'] }}</span>
                            <a href="javascript:void(0);" class="read-more">Read More</a>
                            <a href="javascript:void(0);" class="read-less d-none">Read Less</a>
                        @else
                            {{ $data['description']}}
                        @endif
                    </td>
                   <td> {{$data['transfer_to']}}</td>
                       <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data['ticket_date'])->format('j-M-y')}} ({{$data['ticket_time']}})</td>

                       <td>
                        <span ></span>
                        {{ $data['t_days'] }} Days
                    </td>
                    <td>
                        @if($data['t_days']> 2)
                          <a class="btn btn-danger" href="">Delayed</a>  
                        @else
                          <a class="btn btn-warning" href="">In Process </a>  
                        @endif
                    </td>
                    </tr>    
                    @endforeach
                    
                </tbody>
            </table>
            </div>
        </div>
        <div id="transfer" class="ticket-list myDataTable1">
            <h3>Approval Tickets</h3>
            <table id="myDataTable1">
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Ticket ID</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Description</th>
                        <th>Approval Request</th>
                        <th>Created</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approve_tickets as $data)
                    <tr>
                        <td> <a target="_blank" class="btn btn-success" href="{{ url('ticket/chat/' . encrypt($data->ticket_no)) }}">Chat</a></td>


                       <td>{{$data->ticket_no}}</td>
                       <td>{{$data->student_id}}</td>

                       <td>{{$data->student_name}}</td>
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
                    <td><a class="btn btn-info" href="#">{{$data->approval_request}}</a></td>
                   {{-- <td> <a class="btn btn-info" href="#">{{$data->ticket_sending_status}}</a></td> --}}
                       <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->ticket_date)->format('d-M-y')}} ({{$data->ticket_time}})</td>
                       {{-- <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->ticket_date)->format('d-M-y')}} ({{$data->ticket_time}})</td> --}}

                      
                    </tr>    
                    @endforeach
                </tbody>
            </table>
        </div>
    
        <div id="resolved" class="ticket-list ">
            <h3>Resolved Tickets</h3>
            <table id="myDataTable2">
               
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Ticket ID</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Description</th>
                     {{-- <th>Ticket Transfered</th> --}}
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($resolved_tickets as $data)
                    <tr>
                        <td> <a target="_blank" class="btn btn-success" href="{{ url('ticket/chat/' . encrypt($data->ticket_no)) }}">Chat</a></td>


                       <td>{{$data->ticket_no}}</td>
                       <td>{{$data->student_id}}</td>

                       <td>{{$data->student_name}}</td>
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
                   {{-- <td> <a class="btn btn-info" href="#">{{$data->ticket_sending_status}}</a></td> --}}
                       <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->ticket_date)->format('d-M-y')}} ({{$data->ticket_time}})</td>

                    </tr>    
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.read-more').forEach(button => {
                button.addEventListener('click', function () {
                    const row = this.closest('td');
                    row.querySelector('.short-description').classList.add('d-none');
                    row.querySelector('.full-description').classList.remove('d-none');
                    this.classList.add('d-none');
                    row.querySelector('.read-less').classList.remove('d-none');
                });
            });
    
            document.querySelectorAll('.read-less').forEach(button => {
                button.addEventListener('click', function () {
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
            const tabs = document.querySelectorAll('.tab');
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

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

    <script src="https://cdn.datatables.net/datetime/1.5.4/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script>
    $(document).ready(function() {
    
        $('#myDataTable').DataTable({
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

            $('#myDataTable1').DataTable({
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
            $('#myDataTable3').DataTable({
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
            $('#myDataTable2').DataTable({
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



    })

</script>
@endsection
