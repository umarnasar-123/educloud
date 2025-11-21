@extends('layout.main')
@section('title', 'Student Profile Verification List')

<style>
    .facBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            /* padding:4px 30px 3px 10px; */
            /* margin-top:5px; */
            padding: 2px 20px 2px 5px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .facBadge:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }
</style>

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Profile Verification</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="alert alert-success" id="message_alert" style="display: none;">

    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>S.No</th>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Father Name</th>
                                    <th>CNIC</th>
                                    <th>Program</th>
                                    <th>Faculty</th>
                                    <th>Attachments</th>
                                    <th>Faculty Status</th>
                                    <th>Faculty Verification</th>
                                    <th>Academics Status</th>
                                    <th>Academics Verification</th>
                                    <th>Create Enrollment</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($std_data as $row => $val)
                                    <tr>
                                        <td>{{ ++$row }}</td>
                                        <td><span class="badge badge-cyan">{{ $val->student_id }}</span></td>
                                        <td>{{ $val->student_name }}</td>
                                        <td>{{ $val->father_name }}</td>
                                        <td>{{ isset($val->student_nic) ? $val->student_nic : '-' }}</td>
                                        <td>{{ $val->program_short_name }}</td>
                                        <td><span class="facBadge">{{ $val->faculty_short_name }}</span></td>
                                        <td>
                                            @php
                                                if (isset($val->student_id)) {
                                                    $std_attachments_get = DB::table('students_enrollment')
                                                        ->where('student_id', $val->student_id)
                                                        ->first();
                                                }
                                            @endphp

                                            @if (isset($std_attachments_get->attachments) && isset($std_attachments_get))
                                                @php
                                                    $attachments = json_decode($std_attachments_get->attachments);
                                                @endphp

                                                @foreach ($attachments as $item)
                                                    @php
                                                        $extension = explode('.', $item);
                                                    @endphp
                                                    {{--                                        <td> --}}
                                                    {{--                                            @if ($std_attach_userRights == true && $edit_std_info == true) --}}
                                                    {{--                                                <input type="checkbox" --}}
                                                    {{--                                                       class="delete-checkbox checkSingle largerCheckbox" --}}
                                                    {{--                                                       value="{{ $item }}"> --}}
                                                    {{--                                            @endif --}}
                                                    {{--                                        </td> --}}
                                                    {{-- <input type="hidden" name="student_documents[]" value="{{ url('/').'/public/students/university/'.$student_id.'/'.$item }}"> --}}
                                                    @if (strcmp($extension[1], 'pdf') !== 0)
                                                        <a href="{{ url('/') . '/public/students/university/' . $val->student_id . '/' . $item }}"
                                                            target="_blank" title=" {{ $item }}"><i
                                                                class='fa fa-image' style='font-size:48px;'></i></a>
                                                    @else
                                                        <a href="{{ url('/') . '/public/students/university/' . $val->student_id . '/' . $item }}"
                                                            target="_blank" title=" {{ $item }}"> <i
                                                                class='fas fa-file-pdf'
                                                                style='font-size:48px;color:red'></i></a>
                                                    @endif
                                                @endforeach
                                            @endif

                                        </td>
                                        <td>
                                            @if ($val->faculty_status == 'Pending')
                                                <span id="status_{{ $val->student_id }}"
                                                    class="label label-warning">{{ $val->faculty_status }}</span>
                                            @else
                                                <span class="label label-success">{{ $val->faculty_status }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($dept != 'Academic')
                                                @if ($val->faculty_status == 'Pending')
                                                    <button id="{{ $val->student_id }}"
                                                        onclick="std_verify_fun('{{ $val->student_id }}')"
                                                        class="btn btn-warning faculty_status_btn">Verify</button>
                                                @else
                                                    <button class="btn btn-success">Verified</button>
                                                @endif
                                            @else
                                            @endif
                                        </td>
                                        <td>
                                            @if ($val->acad_status == 'Pending')
                                                <span id="ad_status_{{ $val->student_id }}"
                                                    class="label label-warning">{{ $val->acad_status }}</span>
                                            @else
                                                <span class="label label-success">{{ $val->acad_status }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($dept == 'Academic')
                                                @if ($val->acad_status == 'Pending')
                                                    <button id="ad_{{ $val->student_id }}"
                                                        onclick="std_verify_acad_fun('{{ $val->student_id }}')"
                                                        class="btn btn-warning faculty_acad_btn">Verify</button>
                                                @else
                                                    <button class="btn btn-success">Verified</button>
                                                @endif
                                            @endif
                                        </td>
                                        <td> <button class="btn btn-clrs">Create Enrollment</button></td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function std_verify_fun(student_id) {

            $.ajax({
                url: "{{ route('std-profile-verify_faculty_status') }}",
                type: "POST",
                data: {
                    student_id: student_id
                },
                success: function(data) {

                    if (data.message == "Status update successfully !") {

                        $("#" + student_id).html('Verified');
                        $("#status_" + student_id).html('Approved');
                        $("#" + student_id).addClass('btn-success');
                        $("#" + student_id).removeClass('btn-warning');
                        $("#" + student_id).prop("disabled", true);

                        $("#status_" + student_id).removeClass('label-warning');
                        $("#status_" + student_id).addClass('label-success');

                        $("#message_alert").html(data.message);
                    }
                }
            });
        }


        function std_verify_acad_fun(student_id) {

            $.ajax({
                url: "{{ route('std-profile-verify_acad_status') }}",
                type: "POST",
                data: {
                    student_id: student_id
                },
                success: function(data) {

                    if (data.message == "Status update successfully !") {
                        $("#ad_" + student_id).html('Verified');
                        $("#ad_status_" + student_id).html('Approved');
                        $("#ad_" + student_id).addClass('btn-success');
                        $("#ad_" + student_id).removeClass('btn-warning');
                        $("#ad_" + student_id).prop("disabled", true);

                        $("#ad_status_" + student_id).removeClass('label-warning');
                        $("#ad_status_" + student_id).addClass('label-success');

                        $("#message_alert").html(data.message);
                    }
                }
            });
        }
    </script>
@endsection
