@extends('layout.main')

@section('title', 'Doctor Appointment form')

@section('main')
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.css"> --}}

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h3 class="text-themecolor" style="font-weight: 300">Doctor Appointment Form</h3>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('appointment-list') }}">Doctor Appointment List</a></li>
                    <li class="breadcrumb-item active"><a href="">Doctor Appointment Form</a></li>
                </ol>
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
                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                                     role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .formbold-form-wrapper {
            font-family: "Inter", Arial, Helvetica, sans-serif;
        }

        .formbold-mb-5 {
            margin-bottom: 20px;
        }

        .formbold-pt-3 {
            padding-top: 12px;
        }

        .formbold-main-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            padding-top: 10px;
        }

        .formbold-form-wrapperr {
            margin: 0 auto;
            max-width: 1200px;
            width: 100%;
            background: white;
            padding: 15px;
        }

        .formbold-form-wrapper {
            margin: 0 auto;
            max-width: 1200px;
            width: 100%;
            background: #dee2e6;
            padding-left: 30px;
            padding-right: 30px;
            padding-bottom: 30px;
            padding-top: 17px;
        }

        .formbold-form-label {
            display: block;
            font-weight: 500;
            font-size: 16px;
            color: #07074d;
            margin-bottom: 12px;
        }

        .formbold-form-label-2 {
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 20px;
            padding-top: 10px;
        }

        .formbold-form-label-3 {
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 20px;

        }

        .formbold-form-input {
            width: 100%;
            padding: 12px 24px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: white;
            font-weight: 500;
            font-size: 16px;
            color: #6b7280;
            outline: none;
            resize: none;
        }

        .form-control{
            width: 100%;
            height: 43px;
            padding: 12px 24px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: white;
            font-weight: 500;
            font-size: 16px;
            color: #6b7280;
            outline: none;
            resize: none;
        }

        .form-control:focus {
            border-color: #6a64f1;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .select2 {
            width: 100%;
            /* padding: 12px 24px; */
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: white;
            font-weight: 500;
            font-size: 16px;
            color: #6b7280;
            outline: none;
            resize: none;
        }


        .formbold-form-input:focus {
            border-color: #6a64f1;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .select2:focus {
            border-color: #6a64f1;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .formbold-btn {
            text-align: center;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            width: 100%;
            cursor: pointer;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .formbold--mx-3 {
            margin-left: -12px;
            margin-right: -12px;
        }

        .formbold-px-3 {
            padding-left: 12px;
            padding-right: 12px;
        }

        .flex {
            display: flex;
        }

        .flex-wrap {
            flex-wrap: wrap;
        }

        .w-full {
            width: 100%;
        }


        @media (min-width: 540px) {
            .sm\:w-half {
                width: 50%;
            }
        }


        .ui-timepicker-wrapper {
            width: 200px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .ui-timepicker-clock {
            background-color: #fff;
        }

        .ui-timepicker-container {
            padding: 10px;
        }
    </style>



    <div class="formbold-form-wrapperr">
        <label class="formbold-form-label formbold-form-label-3">
            Search Patient :
        </label>
        <div class="row">
            <div class="col-md-10">
                <div class="formbold-mb-5">
                    <input type="number" id="pat_id" required name="pat_id" placeholder="Search Patient By MR.NO"
                           class="formbold-form-input pat_id" />
                </div>
            </div>
            <div class="col-md-2">

                <button type="button" class="formbold-btn searchBtn" id="searchButton">Search</button>
            </div>
        </div>
    </div>

    <div class="formbold-main-wrapper">

        <div class="formbold-form-wrapper">

            <form action="{{ route('appointment.store') }}" method="POST" id="appoint-form"
                  class="needs-validation validation-wizard wizard-circle">
                {{ csrf_field() }}
                <label class="formbold-form-label formbold-form-label-3">
                    Patient Details:
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="formbold-mb-5">
                            <label for="name" class="formbold-form-label"> Full Name </label>
                            <input type="text" required id="full_name" required name="full_name" placeholder="Full Name"
                                   class="formbold-form-input" />
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="formbold-mb-5">
                            <label for="name" class="formbold-form-label"> Father Name </label>
                            <input type="text" minlength="4" maxlength="100" name="father_name"
                                   placeholder="Father Name" id="father_name" class="formbold-form-input" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> Phone Number </label>
                            <input type="number" minlength="11" name="phone_no" minlength="11" placeholder="Phone Number"
                                   id="phone_no" class="formbold-form-input" />
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> Alternate Phone Number </label>
                            <input type="number" minlength="11" name="alt_phone_no" minlength="11"
                                   placeholder="Alternate Number" id="alt_phone_no" class="formbold-form-input" />
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> Tel. Number </label>
                            <input type="number" minlength="11" name="tel_phone_no" minlength="11"
                                   placeholder="Telephone Number" id="tel_phone_no" class="formbold-form-input" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> MR.NO </label>
                            <input type="number" minlength="7" id="patient_id" name="patient_id"
                                   placeholder="MR.NO" class="formbold-form-input" />
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> Age </label>
                            <input type="number" minlength="2" id="age" name="age" placeholder="Age"
                                   class="formbold-form-input" />
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="formbold-mb-5">
                            <label for="phone" class="formbold-form-label"> Gender </label>
                            <select name="gender" id="gender" class="formbold-form-input"
                                    aria-placeholder="Select Gender">
                                <option value="" selected>--- Select Your Gender ---</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                    </div>

                </div>

                <label class="formbold-form-label formbold-form-label-2">
                    Appointment Details:
                </label>

                <div class="flex flex-wrap formbold--mx-3">
                    <div class="w-full sm:w-half formbold-px-3">
                        <div class="formbold-mb-5 w-full">
                            <label for="name" class="formbold-form-label"> Department Name </label>
                            <select type="text" id="department" name="department_id" placeholder="Department Name"
                                    class="formbold-form-input custom-select select2">
                                <option value="">--- Choose ---</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->department_id }}">
                                        {{ $department->department_name }}-({{ $department->department_short_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="w-full sm:w-half formbold-px-3">
                        <div class="formbold-mb-5">
                            <label for="name" class="formbold-form-label doctor-label"> Doctor Name </label>
                            <select type="text" id="doctor_id" name="doctor_id" placeholder="Doctor Name"
                                    class="formbold-form-input custom-select select2">
                                <option value="">--- Select ---</option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="formbold-mb-5 ">
                            <label for="name" class="formbold-form-label"> Treatment Name </label>
                            <select type="text" name="treatment_id" id="treatment_id" placeholder="Treatment Name"
                                    class="formbold-form-input custom-select select2">
                                <option value="">--- Choose ---</option>
                                @foreach ($ot_assigned_treatments as $item)
                                    <option value="{{ $item->treatment_id }}">{{ $item->treatment_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="formbold-mb-5">
                            <label for="date" class="formbold-form-label"> Appointment Date </label>
                            <input type="date" name="appointment_date" id="appointment_date"
                                   class="formbold-form-input" />
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="formbold-mb-5">
                            <label for="time" class="formbold-form-label"> Appointment Time From </label>
                            <input type="time" readonly name="time_from" id="time_from" placeholder="Time From"
                                   class="formbold-form-input timepicker" />
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="formbold-mb-5">
                            <label for="time" class="formbold-form-label"> Appointment Time To </label>
                            <input type="time" readonly name="time_to" id="time_to" placeholder="Time To"
                                   class="formbold-form-input" />
                        </div>
                    </div>
                </div>

                <div class="formbold-mt-5 formbold-pt-3">
                    <button class="formbold-btn appoint-btn" id="button" value="submit">Book Appointment</button>
                </div>
            </form>
        </div>
    </div>

@endsection


@section('script')
    <script src="https://cdn.example.com/path/to/imask.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment-with-locales.min.js"></script>
    <script src="https://unpkg.com/imask"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var fullNameInput = document.getElementById('full_name');

            var maskOptions = {
                mask: /^[a-zA-Z\s]{0,50}$/,
            };

            var mask = IMask(fullNameInput, maskOptions);

            var fullNameInput = document.getElementById('father_name');

            var maskOptions = {
                mask: /^[a-zA-Z\s]{0,50}$/,
            };

            var mask = IMask(fullNameInput, maskOptions);
        });
    </script>



    <script>
        $(document).ready(function() {


            IMask(
                document.getElementById('phone_no'),
                {
                    mask: '000000000000'
                }

            );
            IMask(
                document.getElementById('alt_phone_no'),
                {
                    mask: '000000000000'
                }

            );
            IMask(
                document.getElementById('tel_phone_no'),
                {
                    mask: '000000000000'
                });

            IMask(
                document.getElementById('age'),
                {
                    mask: '00'
                }
            );



            IMask(
                document.getElementById('patient_id'),
                {
                    mask: '000000000'
                }
            );

            $('#searchButton').click(function() {
                var patientId = $('#pat_id').val();

                $.ajax({
                    url: "{{ route('search.appointment') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        pat_id: patientId
                    },
                    success: function(data) {
                        if (data.status === 200) {
                            console.log(data);
                            var appointmentData = data.appointmentData;
                            $('#full_name').val(appointmentData.name);
                            $('#father_name').val(appointmentData.fname);
                            $('#phone_no').val(appointmentData.cell_no);
                            $('#alt_phone_no').val(appointmentData.phone_no);
                            // $('#tel_phone_no').val(appointmentData.old_no);
                            $('#patient_id').val(appointmentData.patient_id);
                            // $('#age').val(appointmentData.age);
                            setTimeout(() => {
                                console.log(`${appointmentData.gender}`);
                                $("#gender").append(
                                    `<option selected  value="${String(appointmentData.gender)}"> ${String(appointmentData.gender)}</option>`
                                );
                            }, 1000);
                            //
                            //     let doctor = (appointmentData.doctor_id),
                            //     selected_dept = (appointmentData.department_id);
                            //     setTimeout(() => {
                            //
                            //         $("#department").val(selected_dept).select2().trigger('select2:select');
                            //
                            //     }, 100);
                            //     setTimeout(() => {
                            //
                            //         $("#doctor_id").val(doctor).select2().trigger('select2:select');
                            //
                            //     }, 1500);

                            // $('#treatment_id').val(appointmentData.treatment_id).select2().trigger('change');
                            // let dte =  moment(appointmentData.appointment_date).format('MM/DD/YYYY');
                            // let today = new Date(appointmentData.appointment_date).toISOString().split('T')[0];

                            // $("#appointment_date").val(today);
                            // console.log(today);
                            // $('#time_from').val(appointmentData.time_from);
                            // $('#time_to').val(appointmentData.time_to);

                        } else {
                            swal({
                                title: " Oops!",
                                text: " Appointment Not Found! Please Check",
                                icon: "error",
                            });

                        }
                    }
                });
            });




            $(document).on('select2:select', '#department', function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                console.log($(this).val());
                $.ajax({
                    type: "POST",
                    url: '{{ route('get_depart') }}',
                    data: {
                        'department_id': $(this).val()
                    },
                    success: function(response) {
                        var html = response;
                        console.log(html);
                        $(document).find("#doctor_id").empty();
                        $(document).find("#doctor_id").append("<option value='0'>--- Select ---</option>");

                        console.log(response.response.data.length,'looo');
                        if(response.response.data.length > 0){

                            $('.doctor-label').parent().find('#doctor_name').remove();
                            $(document).find('#doctor_id').prop("disabled", false);

                            $.each(response.response.data, function(i, v) {

                                $(document).find("#doctor_id").append("<option value='" + v.emp_id + "'>" + v.emp_name + "</option>");
                                $('.doctor_id').addClass('d-none');
                                $(document).find('#doctor_id').select2().next().show();

                            });
                        } else{

                            $(document).find('#doctor_id').select2().next().hide();
                            if ($('.doctor-label').parent().find('.doctor_id').length === 0) {
                                $('.doctor-label').parent().append('<input type="text" name="doctor_id" placeholder="Doctor Name" id="doctor_name" class="form-control doctor_id">');
                            }
                            $(document).find('#doctor_id').prop("disabled", true);

                        }
                    }
                });

            });

            $('.appoint-btn').on('click', function(e) {

                e.preventDefault();
                let id = 0;
                let doctor_id = $('#doctor_id').val();
                if(doctor_id == 0 ){
                    id =  $('#doctor_name').val();
                }else{
                    id = $('#doctor_id').val();
                }
                let appointment_date = $('#appointment_date').val();
                let time_from = $('#time_from').val();
                let time_to = $('#time_to').val();


                $.ajax({

                    'method': "POST",
                    'url': "{{ route('check.timeslot') }}",
                    'data': {
                        'doctor_id': id,
                        'appointment_date': appointment_date,
                        'time_from': time_from,
                        'time_to': time_to,
                        '_token': '{{ csrf_token() }}'
                    },
                    'datatype': 'json',
                    success: function(respponse) {

                        console.log(respponse.data);
                        if (respponse.data) {
                            swal("Time Slot is Not Available Appointment Already Booked !", "", "info");

                        } else {
                            $('#appoint-form').submit();
                        }
                    }
                });
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $('#time_from').clockpicker({
                donetext: 'Done',
                autoclose: true,
                afterShow: function(input, instance) {
                    var disabledTime = '16:00';

                    var clock = instance.popover.find('.clockpicker-plate');

                    var clockElement = clock.find('[data-time="' + disabledTime + '"]');

                    if (clockElement.length) {
                        clockElement.remove();
                    }
                }
            });

            $('#time_to').clockpicker({
                donetext: 'Done',
                autoclose: true,
                afterShow: function(input, instance) {
                    var disabledTime = '16:00';

                    var clock = instance.popover.find('.clockpicker-plate');

                    var clockElement = clock.find('[data-time="' + disabledTime + '"]');

                    if (clockElement.length) {
                        clockElement.remove();
                    }
                }
            });

        });
    </script>


@endsection
