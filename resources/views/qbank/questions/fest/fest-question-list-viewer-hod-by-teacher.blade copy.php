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
            <!-- DataTables HTML Structure -->

            <div class="table-responsive">
                <table id="kuch-aya-ker" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th> ID</th>
                            <th>TEACHER NAME</th>
                            <th>FACULTY</th>
                            <th>PROGRAM</th>
                            <th>COURSE TITLE</th>
                            <th>TOPIC</th>
                            <th>QUESTION & ANSWER</th>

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
                ajax: function(data, callback, settings) {
                    // Get the start and end dates from the form
                    const startDate = $('#start_date').val();
                    const endDate = $('#end_date').val();

                    $.ajax({
                        url: '{{ route('question.fest_questions_list_viewer_hod_by_filter') }}', // Make sure route name is correct
                        method: 'GET',
                        data: {
                            start_date: startDate,
                            end_date: endDate,
                            draw: data.draw,
                            start: data.start,
                            length: data.length, // ✅ FIXED HERE
                            order: data.order,
                            search: data.search



                        },
                        success: function(response) {
                            callback({
                                draw: response.draw,
                                recordsTotal: response.recordsTotal,
                                recordsFiltered: response.recordsFiltered,
                                data: response.data
                            });
                        }
                    });
                },


                columns: [{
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
                        title: ' ID',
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
                        data: 'faculty_short_name', // Combine necessary fields for "ACTIVITY"
                        name: 'faculty_short_name',
                        title: 'FACULTY',
                    },
                    {
                        data: 'program_short_name', // Or another field for "PAPER TYPE"
                        name: 'program_short_name',
                        title: 'PROGRAM',
                    },

                    {
                        data: 'dental_course_title', // Or another field for "PAPER TYPE"
                        name: 'dental_course_title',
                        title: 'COURSE',
                    },
                    {
                        data: 'topic_course_name', // Or another field for "PAPER TYPE"
                        name: 'topic_course_name',
                        title: 'TOPIC',
                    },
                    {
                        data: '',
                        name: 'question',
                        title: 'QUESTION & ANSWER',
                        render: function(data, type, row) {
                            let html = '<strong>' + row.question + '</strong><br>';

                            for (let i = 1; i <= 5; i++) {
                                const answer = row['answeroption' + i];
                                const status = row['optionstatus' + i];
                                const colorStyle = status == 1 ? 'style="color: green;"' : '';
                                html += `<span ${colorStyle}><strong>${answer}</strong></span><br>`;
                            }

                            return html;
                        }
                    }


                ]



            });

            // Filter data on form submit
            $('#date-range-form').submit(function(e) {
                e.preventDefault();
                table.draw(); // Refresh DataTable with new filters
            });
        });
    </script>

@endsection
