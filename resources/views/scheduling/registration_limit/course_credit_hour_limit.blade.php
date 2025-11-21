@extends('layout.main')
@section('title', 'Credit Hours Limit')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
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

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Leave Apply Form</h4> --}}
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <p>
                        During student course registration some limits are imposed like the student can not register more
                        credit hours than the limit specified here.
                        Individual student needs special permission to bypass this limit in certain situation, otherwise
                        this limit applied on every one.
                    </p>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="program_type">Program Type</label>
                                            <select class="select2 form-control" name="program_type" id="program_type"
                                                onchange="getPrograms(this.value)" required>
                                                <option value="" selected disabled>Select Program Type</option>
                                                <option value="Undergraduate">Undergraduate</option>
                                                <option value="Graduate">Graduate</option>
                                                <option value="Post-Graduate">Post-Graduate</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="program_id">Program Name</label>
                                            <select class="select2 form-control border-col" name="program_id"
                                                id="program_id"
                                                onchange="getSemesters(this.value);getAllSemesters(this.value)" required>
                                                <option value="" selected disabled>Select Program Name</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="semester_id">Semester Name</label>
                                            <select class="select2 form-control" name="semester_id" id="semester_id"
                                                required>
                                                <option value="" selected disabled>Select Semester</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="credit_hr">Credit Hr</label>
                                            <input type="number" class="form-control" name="credit_hr" id="credit_hr"
                                                required>

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <button type="button" class="btn btn-success mr-2 float-right"
                                        onclick="saveCreditHour()">
                                        Submit
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card">

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Leave Apply Form</h4> --}}
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <h4 class="card-title">
                        Credit Hours Allowed In Following Semesters
                    </h4>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table primary-table">
                                        <thead class="bg-success text-white">
                                            <tr>
                                                <th></th>
                                                <th>Program Type</th>
                                                <th>Program</th>
                                                <th>Semester</th>
                                                <th>Credit Hour Limit</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cr_tbody">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('script')

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-Token': $('meta[name=_token]').attr('content')
            }
        });

        function getPrograms(e) {
            $('#program_id').html('');
            $('#semester_id').html('');
            $('#cr_tbody').html('');
            $('#semester_id').append($('<option>', {
                value: '',
                text: 'Select Semester'
            }));

            $('#program_id').append($('<option>', {
                value: '',
                text: 'Select Program'
            }));

            jQuery.ajax({
                url: '{{ route('get-programs-credit-hours') }}',
                type: 'GET',
                data: {
                    program_type: e,
                },
                success: function(data) {

                    $.each(data, function(index, val) {
                        // console.log(index, val)
                        $('#program_id').append($('<option>', {
                            value: val.program_id,
                            text: val.program_short_name
                        }));
                    });
                    // console.log(data);
                },
                error: function(xhr, b, c) {
                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                }
            });
        }

        function getSemesters(e) {
            $('#semester_id').html('');

            $('#semester_id').append($('<option>', {
                value: '',
                text: 'Select Semester'
            }));

            jQuery.ajax({
                url: '{{ route('get-programs-semesters-credit-hours') }}',
                type: 'GET',
                data: {
                    program_id: e,
                },
                success: function(data) {
                    $.each(data, function(index, val) {
                        // console.log(index, val)
                        $('#semester_id').append($('<option>', {
                            value: val.semester_id,
                            text: val.semester_name
                        }));
                    });
                },
                error: function(xhr, b, c) {
                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                }
            });
        }

        function getAllSemesters(e) {
            $('#cr_tbody').html('');

            jQuery.ajax({
                url: '{{ route('get-all-semesters') }}',
                type: 'GET',
                data: {
                    program_id: e,
                },
                success: function(data) {
                    // console.log(data);
                    $('#cr_tbody').append(data);

                    // $.each(data , function(index, val) {
                    //     // console.log(index, val)
                    //     $('#semester_id').append($('<option>', {
                    //         value: val.semester_id,
                    //         text: val.semester_name
                    //     }));
                    // });
                    // console.log(data);
                },
                error: function(xhr, b, c) {
                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                }
            });
        }

        function saveCreditHour() {
            let program_type = $('#program_type').val();
            let program_id = $('#program_id').val();
            let semester_id = $('#semester_id').val();
            let credit_hr = $('#credit_hr').val();
            let tbody = document.getElementById('cr_tbody');
            let tempDiv = document.createElement('div');

            if (program_type != null && program_id != null && semester_id != null && credit_hr != null) {

                jQuery.ajax({
                    url: '{{ route('save-course-credit-hours-limit') }}',
                    type: 'GET',
                    data: {
                        program_type: program_type,
                        program_id: program_id,
                        semester_id: semester_id,
                        credit_hr: credit_hr,
                    },
                    success: function(data) {
                        $('#cr_tbody').append(data);
                        getSemesters($('#program_id').val())
                    },
                    error: function(xhr, b, c) {
                        console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                    }
                });

            } else {
                alert('Please select mandatory field')
            }
        }

        function updateCr(e, val) {
            jQuery.ajax({
                url: '{{ route('update-course-credit-hours-limit') }}',
                type: 'GET',
                data: {
                    id: e,
                    credit_hr: val,
                },
                success: function(data) {
                    // getPrograms($('#program_type').val())
                    if (data == 1) {
                        alert('Semester Credit Hour Updated Successfully')
                    }
                },
                error: function(xhr, b, c) {
                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                }
            });
        }

        function deleteCrHr(e) {

            jQuery.ajax({
                url: '{{ route('delete-course-credit-hours-limit') }}',
                type: 'GET',
                data: {
                    id: e,
                },
                success: function(data) {
                    // getPrograms($('#program_type').val())
                    if (data == 1) {
                        alert('Semester Credit Hour Deleted Successfully')
                        getAllSemesters($('#program_id').val())
                        getSemesters($('#program_id').val())
                    }
                },
                error: function(xhr, b, c) {
                    console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                }
            });
        }
    </script>
@endsection
