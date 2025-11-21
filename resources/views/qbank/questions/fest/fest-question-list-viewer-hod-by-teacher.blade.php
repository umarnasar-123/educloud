@extends('layout.main')
@section('title', '')
@section('style')
    <style>
        .info {
            color: blue !important;
            font-size: 14px !important;
            font-weight: bold !important;
            margin-top: 10px !important;
        }

        .image-container img {
            /* width: 600px !important;
                                                                                                                                                                                                                                    height: 400px !important; */
            width: 400px !important;
            height: 210px !important;
        }

        .image-container img:hover {
            transform: scale(1.5);
            box-shadow: 0 5px 25px 5px #008000 !important;
            transition: .6s ease-in !important;
        }

        #drop-area {
            border: 2px solid #00c282 !important;
            padding: 20px;
            border-radius: 10px;
            background-color: #f8f9fa;
        }

        .instructions {
            font-size: 14px;
        }

        .preview-container {
            /* margin-top: 10px; */
        }

        #file-input {
            margin-bottom: 10px;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .card textarea {
            border: 2px solid #00c282;
        }

        .image-container img {
            border: 2px solid #00c282;
            border-radius: 10px;
        }

        .ans-sec .ans-border {
            border: 1px solid #00c282;
            padding: 10px;
            border-radius: 10px;
        }

        span.select2 .selection>span>span {
            line-height: 40px !important;
            background: #fff;
            border-radius: 3px;
            border: 1px solid #00c282 !important;
        }

        .answer1 {
            color: #fff !important;
            background: #9400ff !important;
            padding: 4px 25px 4px 6px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-weight: 600;
        }

        .answer1:after {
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

        .answer2 {
            color: #fff !important;
            background: #1e78f5 !important;
            padding: 4px 25px 4px 6px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-weight: 600;
        }

        .answer2:after {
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

        .answer3 {
            color: #fff !important;
            background: #00c282 !important;
            padding: 4px 25px 4px 6px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-weight: 600;
        }

        .answer3:after {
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

        .answer4 {
            color: #fff !important;
            background: #ff0000 !important;
            padding: 4px 25px 4px 6px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-weight: 600;
        }

        .answer4:after {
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

        .answer5 {
            color: #ffffff !important;
            background: #678a02 !important;
            padding: 4px 25px 4px 6px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-weight: 600;
        }

        .answer5:after {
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

        .text-wrap1 {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
        }

        /* Add this to your CSS file */
        .dataTables_wrapper .dataTables_paginate {
            display: block !important;
            margin-top: 20px;
        }

        .bulk-actions {
            display: flex;
            align-items: center;
            width: 300px;
        }

        #select-all {
            margin-right: 10px;
        }

        .row-checkbox {
            margin: 0 5px;
        }

        /*
                                                                                                                                                                                                                        .image-container img:hover {
                                                                                                                                                                                                                            transform: scale(1.1);
                                                                                                                                                                                                                            box-shadow: 0 8px 34px 6px #008000 !important;
                                                                                                                                                                                                                            transition: .3s ease-in !important;
                                                                                                                                                                                                                        } */
    </style>

@endsection
@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif




    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2>{{ $faculties[0]->faculty_short_name }}</h2>
                </div>
            </div>
            <form id="filter-form" class="mb-4">
                <div class="row">
                    <div class="col-md-2  mr-4">
                        <label>Term</label>
                        <select id="q-type" class="form-control select2">
                            <option value="">Select Term</option>
                            <option value="fin_mid_term">Both Term</option>
                            <option value="final">FINAL TERM</option>
                            <option value="mid">MID TERM</option>
                            <option value="annual">Annual (BDS Program only)</option>
                        </select>

                    </div>
                    <div class="col-md-3  mr-4">
                        <label>Program</label>
                        <select id="program-filter" class="form-control  select2">
                            <option value="">All Programs</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}">{{ $program->program_short_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mr-4">
                        <label>Course</label>
                        <select id="course-filter" class="form-control  select2">
                            <option value="">All Courses</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->course_id }}">{{ $course->course_title }} CODE {{ $course->course_code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="apply-filter" class="btn btn-primary mt-4">Apply Filter</button>
                        <button type="button" id="reset-filter" class="btn btn-secondary mt-4">Reset</button>
                    </div>
                </div>
            </form>

            <div class="row">
                <div class="col-md-2">
                    <button id="bulk-approve" class="btn btn-success">Bulk Approve</button>
                    <button id="bulk-archive" class="btn btn-danger">Bulk Archive</button>
                </div>
                <div class="col-md-2 ml-4">
                    <button id="duplication-questions" class="btn btn-dark"><b> Check Duplication Questions </b></button>
                </div>

            </div>


            <!-- DataTable -->
            <div class="table-responsive">
                <table id="kuch-aya-ker" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>#</th>
                            <th>EMPLOYEE ID</th>
                            <th>TEACHER NAME</th>
                            <th>FACULTY</th>
                            <th>PROGRAM</th>
                            <th>COURSE TITLE</th>
                            <th>TOPIC</th>
                            <th>TERM</th>
                            <th>QUESTION & ANSWER</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTable will auto-fill data here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection

@section('script')


    <script>
        $(document).ready(function() {


            var table = $('#kuch-aya-ker').DataTable({
                processing: true,
                serverSide: true,
                dom: 'lBfrtip',
                paging: true,
                lengthMenu: [
                    [10, 25, 50, 100, 200, 300], // values
                    [10, 25, 50, 100, 200, 300] // labels
                ],
                ajax: {
                    url: '{{ route('question.fest_questions_list_viewer_hod_by_filter') }}',
                    data: function(d) {
                        d.program_id = $('#program-filter').val();
                        d.course_id = $('#course-filter').val();
                        d.q_type_term = $('#q-type').val();
                    },
                    dataSrc: function(json) {
                        console.log("Server Response:", json);
                        return json.data;
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'select',
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row) {
                            return `<input type="checkbox" class="row-checkbox" value="${row.id}">`;
                        }
                    },
                    {
                        data: null,
                        name: 'serial_no',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'empid',
                        name: 'emp_id',
                        title: 'EMPLOYEE ID',
                    },
                    {
                        data: 'empname',
                        name: 'emp_name',
                        title: 'TEACHER NAME',
                        render: function(data, type, row) {
                            return data ? data : 'N/A';
                        }
                    },
                    {
                        data: 'faculty_short_name',
                        name: 'faculty_short_name',
                        title: 'FACULTY',
                    },
                    {
                        data: 'program_short_name',
                        name: 'program_short_name',
                        className: 'text-wrap',
                        title: 'PROGRAM',
                    },
                    {
                        data: 'dental_course_title',
                        className: 'text-wrap',
                        name: 'dental_course_title',
                        title: 'COURSE',
                    },
                    {
                        data: null,
                        className: 'text-wrap',
                        name: 'topic_name', // can be anything, as it's custom now
                        title: 'TOPIC',
                        render: function(data, type, row) {
                            return row.fop_topic_name ? row.fop_topic_name : (row
                                .dental_topic_name ? row.dental_topic_name : '');
                        }
                    },

                    {
                        data: 'q_type_term',
                        className: 'text-wrap',
                        name: 'q_type_term',
                        title: 'TERM',
                    },
                    {
                        data: '',
                        name: 'question',
                        title: 'QUESTION & ANSWER',
                        // className: 'text-wrap', // 👈 yeh line add karein
                        render: function(data, type, row) {
                            let html = '<strong>' + '' + row.id + '-' + row.question +
                                '</strong><br>';
                            for (let i = 1; i <= 5; i++) {
                                const answer = row['answeroption' + i];
                                const status = row['optionstatus' + i];
                                const colorStyle = status == 1 ? 'style="color: green;"' : '';
                                html += `<span ${colorStyle}><strong>${answer}</strong></span><br>`;
                            }
                            return html;
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        title: 'STATUS',
                    },

                    {
                        data: 'status',
                        name: 'action',
                        title: 'ACTION',
                        render: function(data, type, row) {
                            let options = ['Select', 'Approved', 'Archived'];
                            let html =
                                `<select class="form-control status-dropdown" data-id="${row.id}">`;
                            options.forEach(status => {
                                html +=
                                    `<option value="${status}" ${data === status ? 'selected' : ''}>${status}</option>`;
                            });
                            html += `</select>`;
                            return html;
                        }
                    }


                ],

            });

            $('#apply-filter').click(function() {
                table.ajax.reload();
            });

            $('#reset-filter').click(function() {
                $('#faculty-filter, #program-filter, #course-filter').val('');
                table.ajax.reload();
            });


            // Select/Deselect all checkboxes
            $('#select-all').on('click', function() {
                $('.row-checkbox').prop('checked', this.checked);
            });

            function handleBulkStatusUpdate(newStatus) {
                let selectedIds = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    Swal.fire('No selection', 'Please select at least one row.', 'warning');
                    return;
                }

                Swal.fire({
                    title: `Are you sure?`,
                    html: `You are about to mark <strong>${selectedIds.length}</strong> question(s) as <strong>${newStatus}</strong>.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: `Yes, ${newStatus}!`
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('qb-question-Hod-bulk_update_status') }}", // create this route
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                ids: selectedIds,
                                status: newStatus
                            },
                            success: function(response) {
                                Swal.fire('Success', response.message, 'success');
                                $('#kuch-aya-ker').DataTable().ajax.reload(null, false);
                                // $('#kuch-aya-ker').DataTable().ajax.reload();


                                // ✅ Step 3: Wait 3 seconds then reload the DataTable
                                setTimeout(function() {
                                    $('#select-all').prop('checked', false);

                                    // ✅ Step 2: Uncheck all checkboxes
                                    $('.row-checkbox').prop('checked', false);
                                }, 2000);
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Something went wrong.', 'error');
                            }
                        });
                    }
                });
            }

            $('#bulk-approve').on('click', function() {
                handleBulkStatusUpdate('Approved');
            });

            $('#bulk-archive').on('click', function() {
                handleBulkStatusUpdate('Archived');
            });
        });

        $(document).on('change', '.status-dropdown', function() {
            var newStatus = $(this).val();
            var rowId = $(this).data('id');

            $.ajax({
                url: '{{ route('qb-question-Hod-update_status') }}', // is route ko banayein
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: rowId,
                    status: newStatus
                },
                success: function(response) {
                    if (response.success) {
                        $('#kuch-aya-ker').DataTable().ajax.reload(null,
                            false); // refresh without changing pagination
                    } else {
                        alert('Status update failed!');
                    }
                },
                error: function() {
                    alert('Error occurred while updating status.');
                }
            });
        });
    </script>

    <script>
        document.getElementById('duplication-questions').addEventListener('click', function(e) {
            e.preventDefault(); // stop normal button behavior

            // Get selected values
            let q_type = document.getElementById('q-type').value;
            let program = document.getElementById('program-filter').value;
            let course = document.getElementById('course-filter').value;

            // Prepare base64-encoded values (no need to encode here, already encoded in option values)
            let route = "{{ route('fest-questions-groupDuplicate-questions-faculties-all') }}";

            // Build query string
            let url = route;

            // Redirect to that URL
            window.open(url, '_blank');
        });
    </script>


@endsection
