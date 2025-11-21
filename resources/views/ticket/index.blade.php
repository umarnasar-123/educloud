@extends('layout.main')
@section('title', 'Ticket Chat')
@section('main')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        :root {
            --body-bg: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --msger-bg: #fff;
            --border: 2px solid #ddd;
            --left-msg-bg: #ececec;
            --right-msg-bg: #579ffb;
        }

        html {
            box-sizing: border-box;
        }

        *,
        *:before,
        *:after {
            margin: 0;
            padding: 0;
            box-sizing: inherit;
        }

        .select2-container {
            width: 100% !important;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: var(--body-bg);
            font-family: Helvetica, sans-serif;
        }

        .msger {
            display: flex;
            flex-flow: column wrap;
            justify-content: space-between;
            width: 100%;
            max-width: 100%;
            height: 90vh;
            margin: 25px 10px;
            /* height: calc(100% - 50px); */
            border: var(--border);
            border-radius: 5px;
            background: var(--msger-bg);
            box-shadow: 0 15px 15px -5px rgba(0, 0, 0, 0.2);
        }
        .loader {
            display: none;
            position: fixed;
            /* or 'absolute' depending on your layout needs */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
            /* Adjust this value based on your needs */
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .msger-header {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: var(--border);
            background: #eee;
            color: #666;
        }

        .msger-chat {
            flex: 1;
            overflow-y: scroll;
            padding: 10px;
        }

        .msger-chat::-webkit-scrollbar {
            width: 6px;
        }

        .msger-chat::-webkit-scrollbar-track {
            background: #ddd;
        }

        .msger-chat::-webkit-scrollbar-thumb {
            background: #bdbdbd;
        }

        .msg {
            display: flex;
            align-items: flex-end;
            margin-bottom: 10px;
        }

        .msg:last-of-type {
            margin: 0;
        }

        .msg-img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
            background: #ddd;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            border-radius: 50%;
        }

        .msg-bubble {
            max-width: 450px;
            padding: 15px;
            border-radius: 15px;
            background: var(--left-msg-bg);
        }

        .msg-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .msg-info-name {
            margin-right: 10px;
            font-weight: bold;
        }

        .msg-info-time {
            font-size: 0.85em;
        }

        .left-msg .msg-bubble {
            border-bottom-left-radius: 0;
        }

        .right-msg {
            flex-direction: row-reverse;
        }

        .right-msg .msg-bubble {
            background: var(--right-msg-bg);
            color: #fff;
            border-bottom-right-radius: 0;
        }

        .right-msg .msg-img {
            margin: 0 0 0 10px;
        }

        .msger-inputarea {
            display: flex;
            padding: 10px;
            border-top: var(--border);
            background: #eee;
        }

        .msger-inputarea * {
            padding: 10px;
            border: none;
            border-radius: 3px;
            font-size: 1em;
        }

        .msger-input {
            flex: 1;
            background: #ddd;
        }

        .msger-send-btn {
            margin-left: 10px;
            /* background: white; */
            /* color: black; */
            /* font-weight: bold; */
            cursor: pointer;
            transition: background 0.23s;
        }

        .msger-send-btn:hover {
            /* background: rgb(0, 180, 50); */
        }

        .msger-chat {
            background-color: #fcfcfe;
            /* background-image: url("https://thumb.ac-illust.com/d3/d314242a6b7adb09656101948847f7d0_t.jpeg"); */
        }

        .msger-attachment-btn {
            margin-left: 10px;
            cursor: pointer;
            font-size: 1.2em;
        }

        #file-preview {
            border-top: var(--border);
            background: #f9f9f9;
            margin-top: 5px;
            max-height: 150px;
            overflow-y: auto;
        }

        #file-preview img {
            max-height: 50px;
            margin: 5px;
        }
    </style>
    <section class="msger">
        <header class="msger-header">
            <div class="msger-header-title">
                <i class="fas fa-comment-alt"></i> Complain # {{ $ticket->ticket_no }}
            </div>
            <div class="msger-header-options">
                <span><i class="fas fa-cog"></i></span>
            </div>
        </header>
        <div class="loader"></div>  
        <main class="msger-chat">
            <div class="msg @if ($ticket->ticket_owner_id == Auth::user()->emp_id) right-msg
    @else
        left-msg @endif">
                @php
                    $student = DB::table('students_enrollment')
                        ->leftjoin(
                            'students_pictures',
                            'students_pictures.student_id',
                            '=',
                            'students_enrollment.student_id',
                        )
                        ->where('students_enrollment.student_id', $ticket->ticket_owner_id)
                        ->first();
                    // dd()
                    // dd( $student);
                    $imageData =
                        $student && $student->pic ? 'data:image/jpeg;base64,' . base64_encode($student->pic) : '';
                @endphp
                <div class="msg-img" style="background-image: url({{ $imageData }})"></div>

                <div class="msg-bubble">
                    <div class="msg-info">

                        <div class="msg-info-name">{{ $student->student_name }} - {{ $student->father_name }} ({{$ticket->ticket_owner_id}})</div>

                        <div class="msg-info-time"> {{ $ticket->ticket_time }}</div>
               
                       

                    </div>

                    <div class="msg-text">
                        <strong><b>{{DB::table('students_enrollment_report')->where('class_code_id',$student->class_code_id)->pluck('class_code')->first()  }}</b> </strong> ({{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s',  $ticket->ticket_date)->format('j-M-y') }})<br><br>
                        {{ $ticket->description }}
                    </div>

                    @php
                        $attachments = json_decode($ticket->attachments, true);
                    @endphp
                    @if ($attachments)
                        @foreach ($attachments as $ath)
                            <a href="https://sp.hamdard.edu.pk/public/students/complaint/{{ $ticket->ticket_owner_id }}/{{ $ath }}"
                                style="margin-top: 2px" target="_blank">
                                <img height="100" width="100"
                                    src="https://sp.hamdard.edu.pk/public/students/complaint/{{ $ticket->ticket_owner_id }}/{{ $ath }}"
                                    alt="">
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>



            @foreach ($ticket_msg as $msg)
                @if ($msg->ums_status == 'Transfer_to_Department')
                    <div style='color:grey;text-align:center'>
                        {{ isset($msg->emp_name) ? $msg->emp_name : $student->student_name . ' - ' . $student->father_name }}
                        transfered ticket to ( {{ $msg->category }} ) at ({{ $msg->processing_time }})(
                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                    </div>
                    @if (isset($msg->message))
                        <div style='color:grey;text-align:center'>
                            ({{ $request->message }})
                        </div>
                    @endif
                    @if (isset($msg->description))
                    <div style='color:grey;text-align:center'>
                        ({{ $msg->description }})
                    </div>
                @endif
                @elseif ($msg->ums_status == 'Transfer_to_Employee')
                    <div style='color:grey;text-align:center'>
                        {{ $msg->emp_name }} transfered ticket to <b> (
                            {{ DB::table('employees')->where('emp_id', $msg->assign_to)->pluck('emp_name')->first() }})
                        </b> at ({{ $msg->processing_time }})(
                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                    </div>
                    @if (isset($msg->message))
                        <div style='color:grey;text-align:center'>
                            ({{ $msg->message }})
                        </div>
                    @endif
                    @if (isset($msg->description))
                    <div style='color:grey;text-align:center'>
                        ({{ $msg->description }})
                    </div>
                @endif
                @elseif ($msg->ums_status == 'Approve')
                    <div style='color:green;text-align:center'>
                        Request Approved by {{ $msg->emp_name }}
                        at ({{ $msg->processing_time }})(
                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                    </div>
                    @if (isset($msg->message))
                        <div style='color:green;text-align:center'>
                            ({{ $msg->message }})
                        </div>
                    @endif
                    @if (isset($msg->description))
                    <div style='color:grey;text-align:center'>
                        ({{ $msg->description }})
                    </div>
                @endif
                @elseif ($msg->ums_status == 'Resolved')
                    <div style='color:white;text-align:center ; background-color:green; padding;5px '>
                        Issue is resolved by {{ $msg->emp_name }} at ({{ $msg->processing_time }})(
                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                    </div>
                    
                @elseif ($msg->ums_status == 'Approval Request')
                    <div style='color:red;text-align:center'>
                        {{ $msg->emp_name }} ask approval for this ticket from <b> (
                            {{ DB::table('employees')->where('emp_id', $msg->approval_agent_id)->pluck('emp_name')->first() }})
                        </b> at ({{ $msg->processing_time }})(
                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                    </div>
                    @if (isset($msg->message))
                        <div style='color:red;text-align:center'>
                            ({{ $request->message }})
                        </div>
                    @endif
                    @if (isset($msg->description))
                    <div style='color:grey;text-align:center'>
                        ({{ $msg->description }})
                    </div>
                   
                @endif
                @else
                    <div
                        class="msg @if ($msg->agent_id == Auth::user()->emp_id) right-msg
                @else
                    left-msg @endif ">
                        <div class="msg-img"
                        style="background-image: url('{{ isset($msg->emp_name) 
                        ? 'https://ums.hamdard.edu.pk/public/profile_images/' . $msg->emp_id . '.jpg'
                        :  $imageData }}')">
                        </div>

                        <div class="msg-bubble">
                            <div class="msg-info">
                                <div class="msg-info-name">
                                    {{ isset($msg->emp_name) ? $msg->emp_name : $student->student_name . ' - ' . $student->father_name }}
                                </div>
                                <div class="msg-info-time"> {{ $msg->processing_time }}
                                    ({{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $msg->processing_date)->format('j-M-y') }})
                                </div>
                            </div>

                            <div class="msg-text">
                                {{ $msg->description }}

                                @php
                                    $attachments = json_decode($msg->attachments, true);
                                @endphp
                                @if ($attachments)
                                    @foreach ($attachments as $ath)
                                        <a href="{{ asset('public/students/complaint/' . $ticket->ticket_owner_id . '/' . $ath) }}"
                                            style="margin-top: 2px" target="_blank">
                                            <img height="100" width="100"
                                                src="{{ asset('public/students/complaint/' . $ticket->ticket_owner_id . '/' . $ath) }}"
                                                alt="">
                                        </a>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach


        </main>
        @if ($ticket->ticket_status != 'Closed')
            <form class="msger-inputarea" id="message-form">
                <label for="file-attachment" class="msger-attachment-btn" style="color: black">
                    {{-- 📎 --}}
                    {{-- <input type="file" id="file-attachment" name="files" multiple style="display: none;"> --}}
                    <input type="hidden" id="ticket_no" name="ticket_no" value="{{ $ticket->ticket_no }}">
                    <input type="hidden" id="type" name="type" value="">


                </label>
                <textarea type="text" class="msger-input" id="message-input" placeholder="Enter your message..."> </textarea>

                <button type="button" class="msger-action-btn dropdown-toggle" data-bs-toggle="dropdown">
                    Action
                </button>
                <ul class="dropdown-menu">
                    <li><button type="button" class="dropdown-item msger-send-btn" data-action="Send">Send</button></li>
                    <li><button type="button" class="dropdown-item msger-send-btn" data-action="Resolved">Resolved</button>
                    <li><button type="button" class="dropdown-item msger-send-btn" data-action="Approve">Approve</button>

                    </li>
                    {{-- <li><button type="button" class="dropdown-item action-item" data-action="Transfer_to_Department"
                            data-bs-toggle="modal" data-bs-target="#transferModal1">Transfer to Department</button></li> --}}

                    <li><button type="button" class="dropdown-item action-item" data-action="Approval Request"
                            data-bs-toggle="modal" data-bs-target="#approvalModal">Approval Request</button></li>
                    <li><button type="button" class="dropdown-item action-item" data-action="Transfer_to_Employee"
                            data-bs-toggle="modal" data-bs-target="#transferModal">Transfer to Employee</button></li>
                </ul>
            </form>
        @endif
        <div id="file-preview" style="padding: 10px; display: none;"></div>

        <!-- Modal for Approval Request -->
        <div class="modal fade" id="approvalModal" aria-labelledby="approvalModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="approvalModalLabel">Select Authority for Approval</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @php
                           $complain_emp = DB::table('employees')
                    ->whereIn('hod', [1004736, 1003808])
                    ->get();
                            // dd( $complain_type);
                            
                        @endphp
                        <div class=" col-md-12">
                            <select id="approval-employee" name="approval-employee" class="form-select select2">
                                <option value="">select</option>
                                @foreach ($complain_emp as $emp)
                                    <option value="{{ $emp->emp_id }}">{{ $emp->emp_name }} - {{ $emp->emp_id }}
                                    </option>
                                @endforeach
                                <!-- Employee options populated dynamically -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-action="Approval Request"
                            class="btn btn-primary  msger-send-btn">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Transfer -->
        <div class="modal fade" id="transferModal" aria-labelledby="transferModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="transferModalLabel">Select for Transfer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
                    </div>
                    <div class="modal-body">
                        @php
                            $employees = DB::table('employees')
                            ->join('emp_designation','emp_designation.designation_id','=','employees.designation_id')
                            ->where('emp_status', 'Active')->get();
                        @endphp

                        <select id="transfer-employee" class="form-select select2" data-control="select2">
                            <option value="">select</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->emp_id }}">{{ $emp->emp_name }} - {{ $emp->emp_id }} ({{ $emp->designation }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-action="Transfer_to_Employee"
                            class="btn btn-primary msger-send-btn">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="transferModal1" aria-labelledby="transferModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="transferModalLabel">Select for Transfer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @php
                            $categories = DB::table('complaint_types')->distinct()->pluck('complaint_category');

                            $issues = DB::table('complaint_types')
                                ->select('complaint_category', 'complaint_type_id', 'complaint_type')
                                ->get()
                                ->groupBy('complaint_category');
                        @endphp

                        <label for="category-select">Add Category</label>
                        <select id="category-select" name="category" class="form-control form_wrapper select2">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>

                        <label for="issue-select">Add Issue</label>
                        <select id="issue-select" name="issue" class="form-control form_wrapper select2">
                            <option value="">Select Issue</option>

                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-action="Transfer_to_Department"
                            class="btn btn-primary msger-send-btn">Confirm</button>
                    </div>
                </div>
            </div>
        </div>
    </section>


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
            // File Preview
            const issuesData = @json($issues);

            $("#transfer-employee").select2({
                dropdownParent: $("#transferModal")
            });

            $("#approval-employee").select2({
                dropdownParent: $("#approvalModal")
            });
            $('#category-select').on('change', function() {
                const selectedCategory = $(this).val();
                const issueSelect = $('#issue-select');

                // Clear the previous issues
                issueSelect.empty().append('<option value="">Select Issue</option>');

                if (selectedCategory && issuesData[selectedCategory]) {
                    // Populate the issues for the selected category
                    issuesData[selectedCategory].forEach(function(issue) {
                        issueSelect.append(
                            `<option value="${issue.complaint_type_id}">${issue.complaint_type}</option>`
                        );
                    });
                } else {
                    issueSelect.append('<option value="">No issues found</option>');
                }
            });

            function fetchEmployees(selectId) {

            }

            $('#approvalModal').on('show.bs.modal', function() {
                fetchEmployees('#approval-employee');
            });

            $('#transferModal').on('show.bs.modal', function() {
                fetchEmployees('#transfer-employee');
            });

            // Handle action selection
            $('.action-item').on('click', function() {
                const action = $(this).data('action');
                if (action === 'Send' || action === 'Resolved') {
                    performAction(action);
                }
            });

            // Confirm buttons for modals
            $('#approval-confirm-btn, #transfer-confirm-btn').on('click', function() {
                const modal = $(this).closest('.modal');
                const action = modal.attr('id') === 'approvalModal' ? 'Approval Request' : 'Transfer';
                const empId = modal.find('select').val();
                performAction(action, empId);
                modal.modal('hide');
            });

            $('#file-attachment').on('change', function() {
                const filePreview = $('#file-preview');
                filePreview.empty(); // Clear previous previews
                const files = Array.from(this.files);

                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = $('<img>', {
                            src: e.target.result,
                            css: {
                                maxHeight: '50px',
                                margin: '5px'
                            }
                        });
                        filePreview.append(img);
                    };
                    reader.readAsDataURL(file);
                });

                filePreview.toggle(files.length > 0);
            });

            // Form Submission
            $('.msger-send-btn').on('click', function(e) {
                e.preventDefault();

                const message = $('#message-input').val();
                // const files = $('#file-attachment')[0].files;
                const actionValue = $(this).data('action');

                // let message = $('#message').val();
                let category = $('#category-select').val();
                let issue = $('#issue-select').val();
                let ticket_no = $('#ticket_no').val();

                let data = {
                    message: message,
                    category: category,
                    issue: issue,
                    ticket_no: ticket_no,
                    type: actionValue,
                    approve_emp: $('#approval-employee').val(),
                    transfer_emp: $('#transfer-employee').val(),
                    // files: [] // If you want to send file names, not the actual files
                };

                // if (files.length > 0) {
                //     for (let i = 0; i < files.length; i++) {
                //         data.files.push(files[i].name); // Collect file names
                //     }
                // }

                $.ajax({
                    url: '{{ route('complaint-transfer-chat-store') }}',
                    method: 'POST',
                    contentType: 'application/json', // Ensure content type is JSON
                    dataType: 'json',
                    data: JSON.stringify(data),

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        },
                    success: function(response) {
                        if (response.status) {

                            console.log(response.html);
                            $('#transferModal1').modal('hide')
                            $('#transferModal').modal('hide')
                            $('#approvalModal').modal('hide')

                            // Add the new message to the chat
                            const chat = $('.msger-chat');
                            const newMsg = $(response.html);
                            chat.append(newMsg);
                            $('#message-input').val('');
                            $('#file-attachment').val('');
                            $('#file-preview').hide();
                            $('.msger-chat').animate({
                                scrollTop: $('.msger-chat')[0].scrollHeight
                            }, 'slow');

                        } else {
                            swal.fire('error',
                                response.error, "error");
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                        alert('Failed to send message. Please try again.');
                    }
                });
            });

        });
    </script>
@endsection
