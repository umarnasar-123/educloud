@extends('layout.main')
@section('title', 'Accounts Heirachy')

@section('style')
    <link href="{{ asset('/public/finance_assets/assets/node_modules/sweetalert2/dist/sweetalert2.min.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
    <style>
        .loader {
            display: none;
            position: fixed;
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
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }
    </style>
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item"><a href="">Heirachy list</a></li>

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
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">
                                <div class="loader"></div>

                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('heirarchyUpdate') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label class="control-label">Employee name</label>
                                                <select name="emp_code" id="emp_code"
                                                    class="form-control form_wrapper  select2">
                                                    <option value="">Select</option>
                                                    @foreach ($employees as $key => $value)
                                                        <option value="{{ $value->emp_id }}">
                                                            {{ $value->emp_name }}({{ $value->emp_id }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label">Select the hierachy</label>
                                                <select name="hierarchy" id="hierarchy"
                                                    class="form-control form_wrapper  select2">
                                                    <option value="" selected>Select</option>
                                                    @php
                                                        use App\Models\User;
                                                        $userRights_edit_enrolment_no1 = User::userhaspermission(10491);

                                                    @endphp
                                                    @if ($userRights_edit_enrolment_no1)
                                                        <option value="pcra">Petty Cash </option>
                                                        <option value="loi">Letter of Indent</option>
                                                    @endif
                                                    <option value="fa">Financial advice</option>
                                                    <option value="rfr">Advance Reimbursement</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 level1">
                                            <div class="form-group">
                                                <label class="control-label">Level 1</label>
                                                <select name="level_1" id="level_1"
                                                    class="form-control form_wrapper  select2">
                                                    <option value="" selected>Select</option>
                                                    @foreach ($employees as $key => $value)
                                                        <option value="{{ $value->emp_id }}">
                                                            {{ $value->emp_name }}({{ $value->emp_id }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 level2">
                                            <div class="form-group">
                                                <label class="control-label">Level 2</label>
                                                <select name="level_2" id="level_2"
                                                    class="form-control form_wrapper  select2">
                                                    <option value="" selected>Select</option>
                                                    @foreach ($employees as $key => $value)
                                                        <option value="{{ $value->emp_id }}">
                                                            {{ $value->emp_name }}({{ $value->emp_id }})</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 level3">
                                            <div class="form-group">
                                                <label class="control-label">Level 3</label>

                                                <select name="level_3" id="level_3"
                                                    class="form-control form_wrapper  select2">

                                                    <option value="" selected>Select</option>

                                                    @foreach ($employees as $key => $value)
                                                        <option value="{{ $value->emp_id }}">
                                                            {{ $value->emp_name }}({{ $value->emp_id }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script src="{{ asset('public/assets/swal-alert.js') }}"></script>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#hierarchy').on('change', function() {
                var selected = $(this).val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: '/hierachy/get',
                    data: {
                        type: selected,
                        emp_code: $('#emp_code').val()

                    },
                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },
                    success: function(data) {
                        if (data.status == false) {
                            swal.fire('error',
                                data.message, "error");
                            // $('#hierarchy').val("")
                        } else {

                            if (selected == 'pcra' || selected == 'fa' || selected == 'rfr') {
                                $('.level2').show()
                                $('.level3').show()

                                data.levels.forEach(val => {
                                    if (val.level_no == 1) {
                                        $('#level_1').empty()
                                        $.each(data.emp, function(index, emp) {
                                            var optionText = emp.emp_name +
                                                ' (' + emp.emp_id + ')';
                                            var $option = $('<option></option>')
                                                .val(emp.emp_id)
                                                .text(optionText);
                                            $('#level_1').append($option);

                                            if (emp.emp_id === val.level_id) {
                                                $option.prop('selected', true);
                                            }
                                        });
                                    }

                                    if (val.level_no == 2) {
                                        $('#level_2').empty()
                                        $.each(data.emp, function(index, emp) {
                                            var optionText = emp.emp_name +
                                                ' (' + emp.emp_id + ')';
                                            var $option = $('<option></option>')
                                                .val(emp.emp_id)
                                                .text(optionText);
                                            $('#level_2').append($option);

                                            if (emp.emp_id === val.level_id) {
                                                $option.prop('selected', true);
                                            }
                                        });
                                    }

                                    if (val.level_no == 3) {
                                        $('#level_3').empty()
                                        $.each(data.emp, function(index, emp) {
                                            var optionText = emp.emp_name +
                                                ' (' + emp.emp_id + ')';
                                            var $option = $('<option></option>')
                                                .val(emp.emp_id)
                                                .text(optionText);
                                            $('#level_3').append($option);

                                            if (emp.emp_id === val.level_id) {
                                                $option.prop('selected', true);
                                            }
                                        });
                                    }
                                });
                            } else {
                                data.levels.forEach(val => {
                                    if (val.level_no == 1) {
                                        $('#level_1').empty()
                                        $.each(data.emp, function(index, emp) {
                                            var optionText = emp.emp_name +
                                                ' (' + emp.emp_id + ')';
                                            var $option = $('<option></option>')
                                                .val(emp.emp_id)
                                                .text(optionText);
                                            $('#level_1').append($option);

                                            if (emp.emp_id === val.level_id) {
                                                $option.prop('selected', true);
                                            }
                                        });
                                    }
                                });
                                $('.level2').hide()
                                $('.level3').hide()
                            }
                        }
                    }
                })
            })
            
            $("#save").click(function() {
                $('#saved_as').val('active');
                var formData = new FormData($("#journal_voucher")[0]);
                var url = "{{ route('JournalVoucher-store') }}";

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {
                        if (!data.status) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                string, "error");
                        }
                        if (data.status) {
                            $('#jv_no').val(data.id)
                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                        }
                    }
                });

                return false;
            });
        });
    </script>
@endsection
