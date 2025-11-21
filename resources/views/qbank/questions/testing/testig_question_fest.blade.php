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
            <form id="date-range-form">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="start_date">Start Date:</label>
                            <input class="form-control" type="date" id="start_date" name="start_date">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="end_date">End Date:</label>
                            <input class="form-control" type="date" id="end_date" name="end_date">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <button type="submit" class="btn btn-success mt-3  float-left">Filter</button>
                        </div>
                    </div>
                </div>

            </form>
            <div class="table-responsive">
                <table id="kuch-aya-ker" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>EMPLOYEE ID</th>
                            <th>EMPLOYEE NAME</th>
                            <th>TIMES AGO</th>
                            <th>DATE</th>
                            <th>COURSE TITLE</th>
                            <th>ACTIVITY</th>
                            <th>PAPER TYPE</th>
                            <th>IP</th>
                            <th>SYSTEM NAME</th>
                            <th>ACTION</th>
                            <th>PAGE URL</th>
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

    {{-- <script src="https://cdn.jsdelivr.net/npm/tinymce@5/tinymce.min.js" referrerpolicy="origin"></script> --}}

    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    {{-- <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> --}}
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
                        url: '{{ route('bankpaymentforfinanceUser.bankpaymentforfinanceUser') }}', // Make sure route name is correct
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
                        data: 'emp_id',
                        name: 'emp_id',
                        title: 'EMPLOYEE ID',

                    },
                    {
                        data: 'emp_name',
                        name: 'emp_name',
                        title: 'EMPLOYEE NAME',

                    },

                    {
                        data: 'created_at',
                        name: 'created_at_ago',
                        title: 'TIMES AGO',
                        render: function(data) {
                            var formattedDate = moment(data).format(
                            'dddd, DD MMMM, YYYY | hh:mm A');
                            var fromNow = moment(data).fromNow();
                            return `${formattedDate} <br><small class="text-muted">(${fromNow})</small>`;
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        title: 'DATE',

                    },
                    {
                        data: 'course_title',
                        name: 'course_title',
                        title: 'DETAILS'
                    },
                    {
                        data: 'activity',
                        name: 'activity',
                        title: 'ACTIVITY'
                    },
                    {
                        data: 'paper_type',
                        name: 'paper_type',
                        title: 'PAPER TYPE'
                    },
                    {
                        data: 'ip',
                        name: 'ip',
                        title: 'IP'
                    },
                    {
                        data: 'sys_name',
                        name: 'sys_name',
                        title: 'SYSTEM NAME'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: 'ACTION'
                    },
                    {
                        data: 'page_name',
                        name: 'page_name',
                        title: 'PAGE URL'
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
