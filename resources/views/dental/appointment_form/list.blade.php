@extends('layout.main')
@section('title', 'Doctor Appointment List')

@section('main')

    <style>
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }


    </style>
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Doctor Appointment List</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Doctor Appointment List</li>
                    </ol>
                    <a href="{{ route('appointment.form') }}" class="btn btn-success  d-lg-block m-l-15">
                        <i class="fa fa-plus-circle"></i> Create</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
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

        <!-- row tab1 -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body tab">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link tab-custom active" id="nav-profile-tab" data-toggle="tab"
                                        data-target="#nav-profile" data-name="today" type="button" role="tab" aria-controls="nav-profile"
                                        aria-selected="false">Today Appointment</button>
                                <button class="nav-link tab-custom" id="nav-contact-tab" data-toggle="tab" data-target="#nav-contact"
                                        type="button" data-name="next" role="tab" aria-controls="nav-contact" aria-selected="false"> For the
                                    Next Ten Days Appointment</button>
                                <button class="nav-link tab-custom" id="nav-home-tab" data-toggle="tab" data-target="#nav-home"
                                        type="button" data-name="search" role="tab" aria-controls="nav-home" aria-selected="true">Search
                                    Appointment</button>
                            </div>
                        </nav>

                        <div class="tab-content" id="nav-tabContent">

                            {{-- *********************TAB1******************************** --}}
                            <div class="tab-pane fade show active" id="nav-profile" role="tabpanel"
                                 aria-labelledby="nav-profile-tab">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Today Appointments</h4>
                                        <section>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="table-responsive m-t-40">
                                                        <table id="tbexample1"
                                                               class="display tbexample1 nowrap table table-hover table-striped table-bordered"
                                                               cellspacing="0" width="100%">
                                                            <thead>
                                                            <tr>
                                                                <th>S:NO</th>
                                                                <th>Patient ID</th>
                                                                <th>Full Name</th>
                                                                <th>Father Name</th>
                                                                <th>Phone No</th>
                                                                <th>Alternate Phone No</th>
                                                                <th>Tel.Phone No</th>
                                                                <th>Age</th>
                                                                <th>Gender</th>
                                                                <th>Department</th>
                                                                <th>Doctor</th>
                                                                <th>Treatment</th>
                                                                <th>Appointment Date</th>
                                                                <th>Time From</th>
                                                                <th>Time To</th>
                                                                <th>Status</th>
                                                                <th>Reason</th>
                                                                <th>Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @foreach ($appointments as $key => $row)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $row->patient_id }}</td>
                                                                    <td>{{ $row->full_name }}</td>
                                                                    <td>{{ $row->father_name }}</td>
                                                                    <td>{{ $row->phone_no }}</td>
                                                                    <td>{{ $row->alt_phone_no }}</td>
                                                                    <td>{{ $row->tel_phone_no }}</td>
                                                                    <td>{{ $row->age }}</td>
                                                                    <td>{{ $row->gender }}</td>
                                                                    <td>{{ $row->department_name }}</td>

                                                                    <td>
                                                                        @if (is_numeric($row->doctor_id))
                                                                            {{ $row->employees->emp_name }}
                                                                        @else
                                                                            {{ $row->doctor_id }}
                                                                        @endif
                                                                    </td>


                                                                    <td>{{ $row->treatment_name }}</td>
                                                                    <td>{{ date('d-m-Y', strtotime($row->appointment_date)) }}
                                                                    </td>
                                                                    <td>{{ $row->time_from }}</td>
                                                                    <td>{{ $row->time_to }}</td>
                                                                    <td>
                                                                        {{-- {{ $row->status }} --}}
                                                                        <div class="appointment">

                                                                            <p>Status: <span
                                                                                    class="badge badge-light status-{{ $row->id }} {{ $row->status }}"
                                                                                    id="status-{{ $row->id }}"
                                                                                    style="font-size: 13px;
                                                                                            background-color: #edf1f5;">{{ $row->status }}</span>
                                                                            </p>

                                                                            <a
                                                                                class="badge badge-success confirm-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                onclick="confirmAppointment({{ $row->id }})">Confirm</a>
                                                                            <a
                                                                                class="badge badge-danger cancel-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                onclick="cancelAppointment({{ $row->id }})">Cancel</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="reason-{{ $row->id }}">
                                                                        {{ $row->reason }}
                                                                    </td>
                                                                    <td>
                                                                        <a class="btn btn-primary"
                                                                           href="{{url('appointment/edit')}}?id={{base64_encode($row->id)}}"><i class="fas fa-edit"></i>Edit</a>
                                                                        <a href="{{url('appointment/print')}}?id={{base64_encode($row->id)}}" class="btn btn-info" ><i class="fa fa-print" aria-hidden="true"></i> Print </a>
                                                                    </td>
                                                                </tr>
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>

                            </div>
                            {{-- <----end---> --}}

                            {{-- *********************TAB2******************************** --}}


                            <div class="tab-pane fade" id="nav-contact" role="tabpanel"
                                 aria-labelledby="nav-contact-tab">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">For the Next Ten Days Appointments</h4>
                                        <section>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="table-responsive m-t-40">
                                                        <table id="tbexample2"
                                                               class="display tbexample2 nowrap table table-hover table-striped table-bordered "
                                                               cellspacing="0" width="100%">
                                                            <thead>
                                                            <tr>
                                                                <th>S:NO</th>
                                                                <th>Patient ID</th>
                                                                <th>Full Name</th>
                                                                <th>Father Name</th>
                                                                <th>Phone No</th>
                                                                <th>Alternate Phone No</th>
                                                                <th>Tel.Phone No</th>
                                                                <th>Age</th>
                                                                <th>Gender</th>
                                                                <th>Department</th>
                                                                <th>Doctor</th>
                                                                <th>Treatment</th>
                                                                <th>Appointment Date</th>
                                                                <th>Time From</th>
                                                                <th>Time To</th>
                                                                <th>Status</th>
                                                                <th>Reason</th>
                                                                <th>Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @foreach ($appointment as $key => $row)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $row->patient_id }}</td>
                                                                    <td>{{ $row->full_name }}</td>
                                                                    <td>{{ $row->father_name }}</td>
                                                                    <td>{{ $row->phone_no }}</td>
                                                                    <td>{{ $row->alt_phone_no }}</td>
                                                                    <td>{{ $row->tel_phone_no }}</td>
                                                                    <td>{{ $row->age }}</td>
                                                                    <td>{{ $row->gender }}</td>
                                                                    <td>{{ $row->department_name }}</td>
                                                                    <td>
                                                                        @if (is_numeric($row->doctor_id))
                                                                            {{ $row->employees->emp_name }}
                                                                        @else
                                                                            {{ $row->doctor_id }}
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $row->treatment_name }}</td>
                                                                    <td>{{ date('d-m-Y', strtotime($row->appointment_date)) }}
                                                                    </td>
                                                                    <td>{{ $row->time_from }}</td>
                                                                    <td>{{ $row->time_to }}</td>
                                                                    <td>
                                                                        <div class="appointment">

                                                                            <p>Status: <span
                                                                                    class="badge badge-light status-{{ $row->id }} {{ $row->status }}"
                                                                                    id="status-{{ $row->id }}"
                                                                                    style="font-size: 13px; background-color: #edf1f5;">{{ $row->status }}
                                                                                </span>
                                                                            </p>

                                                                            <a
                                                                                class="badge badge-success confirm-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                onclick="confirmAppointment({{ $row->id }})">Confirm</a>
                                                                            <a
                                                                                class="badge badge-danger cancel-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                onclick="cancelAppointment({{ $row->id }})">Cancel</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="reason-{{ $row->id }}">
                                                                        {{ $row->reason }}
                                                                    </td>
                                                                    <td>
                                                                        <a class="btn btn-primary"
                                                                           href="{{url('appointment/edit')}}?id={{base64_encode($row->id)}}"><i class="fas fa-edit"></i>Edit</a>
                                                                        <a href="{{url('appointment/print')}}?id={{base64_encode($row->id)}}" class="btn btn-info" ><i class="fa fa-print" aria-hidden="true"></i> Print </a>
                                                                    </td>
                                                                </tr>
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                            {{-- <----end---> --}}
                            {{-- *********************TAB3******************************** --}}


                            <div class="tab-pane fade " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Search Appointments</h4>
                                        <form action="{{route('appointment-list')}}/?tab=filter" method="get" >
                                            <input type="hidden" value="search-all" name="que-tab" id="que-tab">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Start Date:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="date" class="form-control singledate1" name="start_date" id="start_date">
                                                        <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <span class="ti-calendar"></span>
                                                        </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>End Date:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="date" class="form-control singledate2" name="end_date" id="end_date">
                                                        <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <span class="ti-calendar"></span>
                                                        </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Status</label>
                                                    <div class="input-group mb-3">
                                                        <select class="form-control" name="status" id="status_filter">
                                                            <option value="all">All</option>
                                                            <option value="Confirmed">Confirmed</option>
                                                            <option value="Pending">Pending</option>
                                                            <option value="Cancelled">Cancelled</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group" style="margin-top: 30px;">
                                                        <button type="submit" class="btn btn-info mb-2" id="filterBtn">
                                                            <i class="fa fa-search"></i> Filter
                                                        </button>
                                                        <a href="{{route('appointment-list')}}" class="d-none clear-btn btn btn-danger mb-2" id="">
                                                            <i class="fa fa-window-close"></i> Clear
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <section>
                                            <h4 class="card-title" style="margin-top: 15px;">View Appointments</h4>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="table-responsive m-t-40">

                                                        <table id="tbexample3"
                                                               class="display tbexample3 nowrap table table-hover table-striped table-bordered"
                                                               cellspacing="0" width="100%">
                                                            <thead>
                                                            <tr>
                                                                <th>S:NO</th>
                                                                <th>Patient ID</th>
                                                                <th>Full Name</th>
                                                                <th>Father Name</th>
                                                                <th>Phone No</th>
                                                                <th>Alternate Phone No</th>
                                                                <th>Tel.Phone No</th>
                                                                <th>Age</th>
                                                                <th>Gender</th>
                                                                <th>Department</th>
                                                                <th>Doctor</th>
                                                                <th>Treatment</th>
                                                                <th>Appointment Date</th>
                                                                <th>Time From</th>
                                                                <th>Time To</th>
                                                                <th>Status</th>
                                                                <th>Reason</th>
                                                                <th>Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @if (!is_null($startDate) && !is_null($endDate) || !is_null($statusFilter))
                                                                @foreach ($appoint as $key => $row)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>{{ $row->patient_id }}</td>
                                                                        <td>{{ $row->full_name }}</td>
                                                                        <td>{{ $row->father_name }}</td>
                                                                        <td>{{ $row->phone_no }}</td>
                                                                        <td>{{ $row->alt_phone_no }}</td>
                                                                        <td>{{ $row->tel_phone_no }}</td>
                                                                        <td>{{ $row->age }}</td>
                                                                        <td>{{ $row->gender }}</td>
                                                                        <td>{{ $row->department_name }}</td>
                                                                        <td>
                                                                            @if (is_numeric($row->doctor_id))
                                                                                {{ $row->employees->emp_name }}
                                                                            @else
                                                                                {{ $row->doctor_id }}
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ $row->treatment_name }}</td>
                                                                        <td>{{ date('d-m-Y', strtotime($row->appointment_date)) }}
                                                                        </td>
                                                                        <td>{{ $row->time_from }}</td>
                                                                        <td>{{ $row->time_to }}</td>
                                                                        <td>
                                                                            {{-- {{ $row->status }} --}}
                                                                            <div class="appointment">

                                                                                <p>Status: <span
                                                                                        class="badge badge-light status-{{ $row->id }} {{ $row->status }}"
                                                                                        id="status-{{ $row->id }}"
                                                                                        style="font-size: 13px;
                                                                                    background-color: #edf1f5;">{{ $row->status }}</span>
                                                                                </p>
                                                                                <a
                                                                                    class="badge badge-success confirm-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                    onclick="confirmAppointment({{ $row->id }})">Confirm</a>
                                                                                <a
                                                                                    class="badge badge-danger cancel-button" style="color: white;
                                                                                    font-size: 12px;"
                                                                                    onclick="cancelAppointment({{ $row->id }})">Cancel</a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="reason-{{ $row->id }}">
                                                                            {{ $row->reason }}
                                                                        </td>
                                                                        <td>
                                                                            <a class="btn btn-primary"
                                                                               href="{{url('appointment/edit')}}?id={{base64_encode($row->id)}}"><i class="fas fa-edit"></i>Edit</a>
                                                                            <a href="{{url('appointment/print')}}?id={{base64_encode($row->id)}}" class="btn btn-info" ><i class="fa fa-print" aria-hidden="true"></i> Print </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                            @else
                                                                <tr>
                                                                    <td class="text-center" colspan="17"> Data Not Found</td>
                                                                </tr>
                                                            @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                            {{-- <----end---> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <!-- ./wrapper -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>


    <script>

        function confirmAppointment(appointmentId) {
            let id = appointmentId;
            let statusElement = $(document).find(".status-" + id);
            let confirmButton = $(document).find(".confirm-button[data-status='Confirmed']");

            if (statusElement.hasClass("Confirmed")) {
                confirmButton.attr("disabled", "disabled");
                swal("Appointment is Already Confirmed!", {
                    icon: "info",
                    timer: 1400,
                });
                return;
            }

            $.ajax({
                type: "POST",
                url: "{{ route('appoint.confirm') }}",
                data: {
                    appointmentId: appointmentId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    let statusElement = $(document).find(".status-" + id);

                    if (statusElement.hasClass("Cancelled")) {
                        let reasonElement = $(document).find(".reason-" + id);
                        reasonElement.text('');
                    }

                    statusElement.removeClass("Cancelled");
                    statusElement.addClass("Confirmed").text('Confirmed');

                    swal({
                        title: "Appointment Confirmed Successfully!",
                        text: "You clicked the button!",
                        icon: "success",
                        timer: 1100
                    });
                },
                error: function(error) {
                    swal({
                        title: "Oops!",
                        text: "An Error Occurred While Confirming the Appointment!",
                        icon: "error",
                    });
                },
            });
        }


        function cancelAppointment(appointmentId) {
            let id = appointmentId;
            let statusElement = $(document).find(".status-" + id);
            if (statusElement.hasClass("Cancelled")) {
                swal("Appointment is Already Cancelled!", {
                    icon: "info",
                    timer: 1400,
                });
                return;
            }

            swal({
                title: "Are You Sure You Want to Cancel Appointment?",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "Enter reason here",
                        type: "text"
                    },
                },
                inputValidator: (value) => {
                    if (/^\d+$/.test(value)) {
                        return "Only non-numeric characters are allowed!";
                    }
                },
                icon: "warning",
                buttons: ["No", "Yes"],
                dangerMode: true,
            })
                .then((reason) => {
                    if (reason) {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('appoint.cancel') }}",
                            data: {
                                appointmentId: appointmentId,
                                reason: reason,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(data) {
                                $(document).find(".status-" + id).removeClass("Confirmed");
                                $(document).find(".status-" + id).addClass("Cancelled").text("Cancelled");
                                $(document).find(".reason-" + id).text(reason);
                                swal("Appointment Cancelled Successfully!", {
                                    icon: "success",
                                    timer: 1100,
                                });
                            },
                            error: function(error) {
                                swal({
                                    title: "Oops!",
                                    text: "An Error Occurred While Cancelling the Appointment!",
                                    icon: "error"
                                });
                            }
                        });
                    } else {
                        swal("Appointment is Not Cancelled!", {
                            icon: "info",
                            timer: 1400,
                        });
                    }
                });
        }



    </script>

    <script>

        $(document).ready(function() {

            let que_tab = '@php if(isset($_GET["que-tab"])) echo($_GET["que-tab"]); else echo "";  @endphp',
                start_date = '@php if(isset($_GET["start_date"])) echo($_GET["start_date"]); else echo "";  @endphp',
                end_date  = '@php if(isset($_GET["end_date"])) echo($_GET["end_date"]); else echo "";  @endphp';

            if(que_tab  != '' && que_tab == 'search-all') {

                $('#start_date').val(start_date);
                $('#end_date').val(end_date);
                $('.clear-btn').removeClass('d-none');
                $('.tab-custom').removeClass('active');
                $('.tab-pane').removeClass('active');
                $('#nav-home-tab').addClass('active');
                $('#nav-home').addClass('active show');
            }


            $(function() {
                var table = $('#tbexample1').DataTable({
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": true,
                    "buttons": ["copy", "csv", "excel", "pdf", "print"],
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                }).buttons().container().appendTo('#tbexample1_wrapper .col-md-6:eq(0)');

            });

            $(function() {
                var table = $('#tbexample2').DataTable({
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": true,
                    "buttons": ["copy", "csv", "excel", "pdf", "print"],
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                }).buttons().container().appendTo('#tbexample2_wrapper .col-md-6:eq(0)');

            });

            $(function() {
                var table = $('#tbexample3').DataTable({
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": true,
                    "buttons": ["copy", "csv", "excel", "pdf", "print"],
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                }).buttons().container().appendTo('#tbexample3_wrapper .col-md-6:eq(0)');

            });



        });
    </script>

@endsection
