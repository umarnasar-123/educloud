@extends('layout.finance_main')
@section('title', 'CREATE TAX SECTION')

@section('main')

    <style>
        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
            /* box-shadow: 10px 10px 5px #333F4F; */
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
            /* border-radius: 10px !important; */
        }

        tr td:nth-child(4) {
            text-align: left;
        }

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }
    </style>

    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Measurement Of Unit Code</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('taxsection-list') }}">Measurement Of Unit Code Listing</a></li>
                    <li class="breadcrumb-item active">Create Measurement Of Unit Code</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row row mt-lg-n3">
        <div class="col-md-12">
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
            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Tax Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>Create Tax Section</h4>
                                    </div>
                                </div>

                                <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('taxsection-list') }}">View All</a></li>
                                        {{-- <li id="submitBtn" class="btn mr-2 btn-primary"><a href="#">Update</a></li> --}}
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('taxsection-store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>
                                        @php
                                            $company_list = DB::table('acc_companies')->get();
                                        @endphp
                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($company_list as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="company_title" placeholder="Company Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Select Head Of Taxation</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="head_of_taxation_code" id="check_head_of_taxation_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('head_of_taxation_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_of_taxation_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Of Taxation Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="head_of_taxation_title" placeholder="Head Of Taxation Title"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                        <div class="row mb-xl-n3">

                                            <div class="col-md-2">
                                                <div class="form-group mt-2" id="">
                                                    <label>Select Type Of Taxation</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group" id="">
                                                    <select name="type_of_taxation_code" id="check_type_of_taxation_code"
                                                        class="form-control select2" required>
                                                        <option value="" disabled selected>Select</option>
                                                    </select>
                                                </div>

                                                @if ($errors->first('type_of_taxation_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('type_of_taxation_code') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group mt-2" id="">
                                                    <label>Type Of Taxation Title</label>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control" readonly
                                                            id="type_of_taxation_title" placeholder="Type Of Taxation Title"
                                                            style="border: 2px solid #000000 !important;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Select Head Of Tax Section</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="head_of_tax_section_code" id="check_head_of_tax_section_code"
                                                        class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('head_of_tax_section_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_of_tax_section_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Of Tax Section Title</label>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                           id="head_of_tax_section_title" placeholder="Head Of Tax Section Title"
                                                           style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Define Tax Section Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="tax_section_code"
                                                        id="check_tax_section_code"
                                                        placeholder="Tax Section Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('tax_section_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('tax_section_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Define Tax Section</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="tax_section"
                                                        id="check_tax_section" placeholder="Tax Section">
                                                </div>
                                            </div>
                                            @if ($errors->first('tax_section'))
                                                <div class="text-danger">
                                                    {{ $errors->first('tax_section') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="submit-btn d-flex justify-content-between">
                                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                        {{-- <button id="submitBtn" class="btn btn-success mr-2">
                                            <a style="color: #fff;" href="{{ route('bank.list') }}">Listing</a>
                                        </button> --}}
                                    </div>
                                </form>
                            </div>

                            <div class="card-body p-b-0">
                                <div class="table-responsive scrollit m-t-20">
                                    <table id="example23"
                                        class="display nowrap text-center table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>SNO</th>
                                                <th>Company Code</th>
                                                <th>Head Of Taxation</th>
                                                <th>Type of Taxation Code</th>
                                                <th>Head Of Tax Section Code</th>
                                                <th>Tax Section Code</th>
                                                <th>Tax Section</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($data_acc as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->assign_company }} ({{ $row->company_name }})</td>
                                                    <td>{{ $row->head_of_taxation_code }} ({{ $row->head_of_taxation }})</td>
                                                    <td>{{ $row->type_of_taxation_code }} ({{ $row->type_of_taxation }})</td>
                                                    <td>{{ $row->head_of_tax_section_code }} ({{ $row->head_of_tax_section }})</td>
                                                    <td>{{ $row->tax_section_code }}</td>
                                                    <td>{{ $row->tax_section }}</td>
                                                    <td>{{ $row->created_at }}</td>
                                                    <td>{{ $row->status }}</td>
                                                    {{-- <td><a href="{{route('chart-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                                </tr>
                                            @endforeach

                                        </tbody>
                                        <tfoot style=" color: white; background: #333f4f;">
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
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


 // Wait for the DOM to be fully loaded
 document.addEventListener("DOMContentLoaded", function() {
        // Get the alert element
        var alertElement = document.getElementById('success-alert');

        // Show the alert for 2 seconds
        if (alertElement) {
            setTimeout(function() {
                // Slide up the alert after 2 seconds
                $(alertElement).slideUp();
            }, 2000);
        }
    });


        //Get Company title by code and check duplicate
        $("#check_company_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var head_of_taxation_code = $('#check_head_of_taxation_code').val();
            var type_of_taxation_code = $('#check_type_of_taxation_code').val();
            var head_of_tax_section_code = $('#check_head_of_tax_section_code').val();
            var tax_section_code = $('#check_tax_section_code').val();
            var tax_section = $('#check_tax_section').val();
            $.ajax({
                url: "{{ url('/acc/taxsection/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_taxation_code': head_of_taxation_code,
                    'type_of_taxation_code': type_of_taxation_code,
                    'head_of_tax_section_code': head_of_tax_section_code,
                    'tax_section_code': tax_section_code,
                    'tax_section': tax_section
                },
                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $("#head_of_taxation_title").val('');
                    $("#type_of_taxation_title").val('');
                    $("#head_of_tax_section_title").val('');
                    $("#check_head_of_taxation_code").html(data.response.headoftaxation_dropdown);
                    $("#check_type_of_taxation_code").html(data.response.typeoftaxation_dropdown);
                    $("#check_head_of_tax_section_code").html(data.response.headoftaxsection_dropdown);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_head_of_taxation_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_taxation_code = $('#check_head_of_taxation_code').val();
            var type_of_taxation_code = $('#check_type_of_taxation_code').val();
            var head_of_tax_section_code = $('#check_head_of_tax_section_code').val();
            var tax_section_code = $('#check_tax_section_code').val();
            var tax_section = $('#check_tax_section').val();
            $.ajax({
                url: "{{ url('/acc/taxsection/get-headoftaxationtitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_taxation_code': head_of_taxation_code,
                    'type_of_taxation_code': type_of_taxation_code,
                    'head_of_tax_section_code': head_of_tax_section_code,
                    'tax_section_code': tax_section_code,
                    'tax_section': tax_section
                },
                success: function(data) {
                    $('#head_of_taxation_title').val(data.response.headtaxation_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_type_of_taxation_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_taxation_code = $('#check_head_of_taxation_code').val();
            var type_of_taxation_code = $('#check_type_of_taxation_code').val();
            var head_of_tax_section_code = $('#check_head_of_tax_section_code').val();
            var tax_section_code = $('#check_tax_section_code').val();
            var tax_section = $('#check_tax_section').val();
            $.ajax({
                url: "{{ url('/acc/taxsection/get-typeoftaxationtitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_taxation_code': head_of_taxation_code,
                    'type_of_taxation_code': type_of_taxation_code,
                    'head_of_tax_section_code': head_of_tax_section_code,
                    'tax_section_code': tax_section_code,
                    'tax_section': tax_section
                },
                success: function(data) {
                    $('#type_of_taxation_title').val(data.response.typetaxation_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

 $("#check_head_of_tax_section_code").change(function(e) {
     e.preventDefault();
     $.ajaxSetup({
         headers: {
             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
     });
     var company_code = $('#check_company_code').val();
     var head_of_taxation_code = $('#check_head_of_taxation_code').val();
     var type_of_taxation_code = $('#check_type_of_taxation_code').val();
     var head_of_tax_section_code = $('#check_head_of_tax_section_code').val();
     var tax_section_code = $('#check_tax_section_code').val();
     var tax_section = $('#check_tax_section').val();
     $.ajax({
         url: "{{ url('/acc/taxsection/get-headofsectiontitlebyid') }}",
         method: "POST",
         data: {
             'company_code': company_code,
             'head_of_taxation_code': head_of_taxation_code,
             'type_of_taxation_code': type_of_taxation_code,
             'head_of_tax_section_code': head_of_tax_section_code,
             'tax_section_code': tax_section_code,
             'tax_section': tax_section
         },
         success: function(data) {
             $('#head_of_tax_section_title').val(data.response.headsection_title);

             if (data.response.duplicate_error == 1) {
                 $('#duplicate_error').show();
                 $('#submitBtn').attr('disabled', true);
             } else {
                 $('#duplicate_error').hide();
                 $('#submitBtn').attr('disabled', false);
             }
         }
     });
 })


        $('#check_tax_section_code').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_tax_section').keyup(function(e) {
            checkduplicatedata();
        });

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_taxation_code = $('#check_head_of_taxation_code').val();
            var type_of_taxation_code = $('#check_type_of_taxation_code').val();
            var head_of_tax_section_code = $('#check_head_of_tax_section_code').val();
            var tax_section_code = $('#check_tax_section_code').val();
            var tax_section = $('#check_tax_section').val();
            $.ajax({
                url: "{{ url('/acc/taxsection/check-taxsectiondata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_taxation_code': head_of_taxation_code,
                    'type_of_taxation_code': type_of_taxation_code,
                    'head_of_tax_section_code': head_of_tax_section_code,
                    'tax_section_code': tax_section_code,
                    'tax_section': tax_section

                },
                success: function(data) {
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        }

        $(".alert-success").delay(2000).slideUp(300);
    </script>
@endsection
