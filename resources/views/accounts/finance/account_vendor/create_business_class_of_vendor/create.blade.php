@extends('layout.finance_main')

@section('title', 'Create Business Class Of Vendor')

@section('main')
    <style>
        .close {
            float: right;
            font-size: 21px;
            font-weight: bold;
            line-height: 1;
            color: #000;
            text-shadow: 0 1px 0 #fff;
            opacity: .2;
        }

        .close:hover,
        .close:focus {

            color: #000;

            text-decoration: none;

            cursor: pointer;

            opacity: .5;

        }



        button.close {

            padding: 0;

            cursor: pointer;

            background: transparent;

            border: 0;

            -webkit-appearance: none;

        }



        .alert {

            padding: 15px;

            margin-bottom: 20px;

            border: 1px solid transparent;

            border-radius: 4px;

        }



        .alert h4 {

            margin-top: 0;

            color: inherit;

        }



        .alert .alert-link {

            font-weight: bold;

        }



        .alert>p,

        .alert>ul {

            margin-bottom: 0;

        }



        .alert>p+p {

            margin-top: 5px;

        }



        .alert-dismissable {

            padding-right: 35px;

        }



        .alert-dismissable .close {

            position: relative;

            top: -2px;

            right: -21px;

            color: inherit;

        }



        .alert-danger {

            background-color: #f2dede;

            border-color: #ebccd1;

            color: #a94442;

        }



        .alert-danger hr {

            border-top-color: #e4b9c0;

        }



        .alert-danger .alert-link {

            color: #843534;

        }



        .alert {

            border-radius: 0;

            -webkit-border-radius: 0;

            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.11);

        }



        .alert .sign {

            font-size: 20px;

            vertical-align: middle;

            margin-right: 5px;

            text-align: center;

            width: 25px;

            display: inline-block;

        }



        .alert-warning {

            background-color: #fcf8e3;

            border-color: #f1daab;

            color: #c09853;

        }



        .alert-danger {

            background-color: #f2dede;

            border-color: #e0b1b8;

            color: #b94a48;

        }



        .alert-white {

            background-image: linear-gradient(to bottom, #FFFFFF, #F9F9F9);

            border-top-color: #d8d8d8;

            border-bottom-color: #bdbdbd;

            border-left-color: #cacaca;

            border-right-color: #cacaca;

            color: #404040;

            padding-left: 61px;

            position: relative;

        }



        .alert-white .icon {

            text-align: center;

            width: 45px;

            height: 100%;

            position: absolute;

            top: -1px;

            left: -1px;

            border: 1px solid #bdbdbd;

        }



        .alert-white .icon:after {

            -webkit-transform: rotate(45deg);

            -moz-transform: rotate(45deg);

            -ms-transform: rotate(45deg);

            -o-transform: rotate(45deg);

            -webkit-transform: rotate(45deg);

            display: block;

            content: '';

            width: 10px;

            height: 10px;

            border: 1px solid #bdbdbd;

            position: absolute;

            border-left: 0;

            border-bottom: 0;

            top: 50%;

            right: -6px;

            margin-top: -5px;

            background: #fff;

        }



        .alert-white.rounded {

            border-radius: 3px;

            -webkit-border-radius: 3px;

        }



        .alert-white.rounded .icon {

            border-radius: 3px 0 0 3px;

            -webkit-border-radius: 3px 0 0 3px;

        }



        .alert-white .icon i {

            font-size: 20px;

            color: #FFF;

            left: 12px;

            margin-top: -10px;

            position: absolute;

            top: 50%;

        }



        .alert-white.alert-danger .icon,

        .alert-white.alert-danger .icon:after {

            border-color: #ca452e;

            background: #da4932;

        }



        .alert-white.alert-info .icon,

        .alert-white.alert-info .icon:after {

            border-color: #3a8ace;

            background: #4d90fd;

        }



        .alert-white.alert-warning .icon,

        .alert-white.alert-warning .icon:after {

            border-color: #d68000;

            background: #fc9700;

        }



        .alert-white.alert-success .icon,

        .alert-white.alert-success .icon:after {

            border-color: #54a754;

            background: #60c060;

        }



        .error_color {

            color: red;

        }

        select.form-control.form-control-sm {

    background: #f1f1f1;;

}

input.form-control.form-control-sm {

    background: #f1f1f1;;

}

    </style>

    <div class="row page-titles">

        <div class="col-md-6 align-self-center">

            <h4 class="text-themecolor">Create Business Class Of Vendor</h4>

        </div>

        <div class="col-md-6 align-self-center text-right">

            <div class="d-flex justify-content-end align-items-center">

                <ol class="breadcrumb">



                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active"><a href="{{ route('createbusinessclassofvendor-list') }}">List</a></li>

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

            @if (session()->has('error'))

            <div class="alert alert-danger">

                {{ session()->get('error') }}

            </div>

        @endif



            {{-- NEW ERROR  --}}

            {{-- @if (session()->has('data_errors'))

                @php

                    $error_data = session()->get('data_errors');

                @endphp

                <div class='content'>

                    <div class="alert alert-danger alert-white rounded">

                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

                        <div class="icon"><i class="fa fa-times-circle"></i></div>

                        <strong><b>Error! Already Status Active :</b></strong> <br>

                        <strong>Company:</strong> <span class="error_color">{{ $error_data['company_code'] }}

                            ({{ $error_data['company_title'] }})</span> <br>

                            <strong>Head Of Vendor Code:</strong> <span

                            class="error_color">{{ $error_data['head_of_vendor_code'] }}({{ $error_data['head_of_vendor_title'] }})

                        </span> <br>

                        <strong>Group Of Vendor Code:</strong> <span class="error_color">{{ $error_data['group_of_vendor_code'] }}</span> <br>

                        <strong>Group Of Vendor:</strong> <span class="error_color">{{ $error_data['group_of_vendor'] }}</span> <br>

                        <span style="color: red;font-weight: 500;">If You Want to Change Coding Range First Deactive</span>

                 

                    </div>

                </div>

            @endif --}}

            {{-- NEW ERROR  --}}



            <div class="card">



                <div class="card-body p-b-0">

                    <!-- Tab panes -->

                    <div class="tab-content">

                        <div class="tab-pane active" role="tabpanel">

                            <div class="p-20">

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">

                                    Duplicate Data!

                                </div>

                                <form class="form pt-3" method="post" enctype="multipart/form-data"

                                    action="{{ route('createbusinessclassofvendor-store') }}">

                                    @CSRF

                                    <div class="row">

                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Select Company Code</label>

                                                <div class="input-group mb-3">

                                                    @php

                                                        $company_list = DB::table('acc_companies')->get();

                                                    @endphp

                                                    <select name="assign_company" id="check_company_code"

                                                        class="form-control select2" required>

                                                        <option value="">Select</option>

                                                        @foreach ($company_list as $item)

                                                            <option value="{{ $item->company_code }}">

                                                                {{ $item->company_code . ' (' . $item->company_name . ')' }}

                                                            </option>

                                                        @endforeach

                                                    </select>

                                                </div>

                                                <div class="text-danger" id="company_code_error"></div>

                                                @if ($errors->first('company'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('company') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Company Title</label>

                                                <div class="input-group mb-3">

                                                    <input type="text" id="company_title" class="form-control" disabled>

                                                </div>

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Select Head of Vendor Code</label>

                                                <div class="input-group mb-3">

                                                    <select name="head_of_vendor_code" id="check_head_of_vendor_code"

                                                        class="form-control select2" required>

                                                        <option value="">Select</option>



                                                    </select>

                                                </div>

                                                <div class="text-danger" id="head_of_vendor_error"></div>

                                                @if ($errors->first('head_of_vendor_code'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('head_of_vendor_code') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Head of Vendor Title</label>

                                                <div class="input-group mb-3">

                                                    <input type="text" id="head_of_vendor_title" class="form-control"

                                                        disabled>

                                                </div>

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Select Group of Vendor Code</label>

                                                <div class="input-group mb-3">

                                                    <select name="group_of_vendor_code" id="check_group_of_vendor_code"

                                                        class="form-control select2" required>

                                                        <option value="">Select</option>



                                                    </select>

                                                </div>

                                                <div class="text-danger" id="group_of_vendor_error"></div>

                                                @if ($errors->first('group_of_vendor_code'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('group_of_vendor_code') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Group of Vendor Title</label>

                                                <div class="input-group mb-3">

                                                    <input type="text" id="group_of_vendor_title" class="form-control"

                                                        disabled>

                                                </div>

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Select Vendor Type Code</label>

                                                <div class="input-group mb-3">

                                                    <select name="vendor_type_code" id="check_vendor_type_code"

                                                        class="form-control select2" required>

                                                        <option value="">Select</option>



                                                    </select>

                                                </div>

                                                <div class="text-danger" id="vendor_type_code_error"></div>

                                                @if ($errors->first('vendor_type_code'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('vendor_type_code') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <div class="form-group" id="">

                                                <label>Vendor Type Title</label>

                                                <div class="input-group mb-3">

                                                    <input type="text" id="vendor_type_code_title" class="form-control"

                                                        disabled>

                                                </div>

                                            </div>

                                        </div>

                                        

                                        

                                        <input type="hidden" value="Active" name="status">



                                        {{-- <div class="col-md-2">

                                            <div class="form-group" id="">

                                                <label>Status</label>

                                                <input type="checkbox" class="form-control" id="status" name="status"

                                                    value="Active" style="margin-left:-47px">

                                            </div>

                                        </div> --}}

                                    </div> <!-- Row -->

                                    <div class="row">

                                        <div class="col-md-5">

                                            <label>Define Vendor Business Class Code</label>

                                            <div class="input-group mb-3">

                                                <input type="text" class="form-control" name="vendor_business_class_code"

                                                    id="check_vendor_business_class_code" placeholder="Enter Vendor Business Class Code" required>

                                                @if ($errors->first('vendor_business_class_code'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('vendor_business_class_code') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>



                                        <div class="col-md-5">

                                            <label>Define Vendor Business Class</label>

                                            <div class="input-group mb-3">

                                                <input type="text" class="form-control" name="vendor_business_class"

                                                    id="check_vendor_business_class" placeholder="Enter Vendor Business Class" required>

                                                @if ($errors->first('vendor_business_class'))

                                                    <div class="text-danger">

                                                        {{ $errors->first('vendor_business_class') }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>

                                    </div>



                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>

                                </form>

                            </div>

                            <table id="employeeTable" class="display nowrap table table-hover table-responsive table-striped table-bordered"

                                cellspacing="0" width="100%">

                                <thead>

                                    <tr>

                                        <th>SNO</th>

                                        <th>Company Code</th>

                                        <th>Head of Vendor Code</th>

                                        <th>Group of Vendor Code</th>

                                        <th>Vendor Type Code</th>

                                        <th>Vendor Business Class Code</th>

                                        <th>Vendor Business Class</th>

                                        <th>Created at</th>

                                        <th>Status</th>

                                        {{-- <th>Edit</th> --}}

                                    </tr>

                                </thead>

                                <tbody>



                                    @foreach ($data_list as $key => $data)

                                        <tr>

                                            <td>{{ ++$key }}</td>

                                            <td>

                                                {{ $data->assign_company }}

                                            </td>

                                            <td>{{ $data->head_of_vendor_code }}</td>

                                            <td>{{ $data->group_of_vendor_code }}</td>

                                            <td>{{ $data->vendor_type_code }}</td>

                                            <td>{{ $data->vendor_business_class_code }}</td>

                                            <td>{{ $data->vendor_business_class }}</td>

                                            <td>{{ $data->created_at }}</td>

                                            <td>{{ $data->status }}</td>

                                            {{-- <td><a href="{{route('glaccautocodecreation-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}

                                        </tr>

                                    @endforeach



                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



@endsection



@section('script')



<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">



    <!-- DataTables JS -->

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js">

    </script>



    <!-- DataTables Buttons CSS -->

    <link rel="stylesheet" type="text/css"

        href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">



    <!-- DataTables Buttons JS -->

    <script type="text/javascript" charset="utf8"

        src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">

    </script>









<script>

     $(document).ready(function() {

            var dataTable = $('#employeeTable').DataTable({

                dom: 'Blfrtip',

            });

        });

</script>

    <script>

        //Get Company title by code and check duplicate



        $("#check_company_code").change(function(e) {

            e.preventDefault();

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            var company_code = $(this).val();

            var head_of_vendor_code = $('#check_head_of_vendor_code').val();

            var group_of_vendor_code = $('#check_group_of_vendor_code').val();

            var vendor_type_code = $('#check_vendor_type_code').val();

            var vendor_business_class_code = $('#check_vendor_business_class_code').val();

            var vendor_business_class = $('#check_vendor_business_class').val();

            $.ajax({

                url: "{{ url('/acc/createbusinessclassofvendor/get-companytitlebyid') }}",

                method: "POST",

                data: {

                    'company_code': company_code,

                    'head_of_vendor_code': head_of_vendor_code,

                    'group_of_vendor_code': group_of_vendor_code,

                    'vendor_type_code': vendor_type_code,

                    'vendor_business_class_code': vendor_business_class_code,

                    'vendor_business_class': vendor_business_class,

                },

                success: function(data) {

                    $('#company_title').val(data.response.company_title);

                    $("#check_head_of_vendor_code").html(data.response.headofvendor_dropdown);

                    $("#check_group_of_vendor_code").html(data.response.groupofvendor_dropdown);

                    $("#check_vendor_type_code").html(data.response.vendortype_dropdown);

                    $('#head_of_vendor_title').val('');

                    $('#group_of_vendor_title').val('');

                    $('#vendor_type_code_title').val('');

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



 //Get Head Of Vendor code and check duplicate

 $("#check_head_of_vendor_code").change(function(e) {

            e.preventDefault();

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            var company_code = $('#check_company_code').val();

            var head_of_vendor_code = $('#check_head_of_vendor_code').val();

            var group_of_vendor_code = $('#check_group_of_vendor_code').val();

            var vendor_type_code = $('#check_vendor_type_code').val();

            var vendor_business_class_code = $('#check_vendor_business_class_code').val();

            var vendor_business_class = $('#check_vendor_business_class').val();



            $.ajax({

                url: "{{ url('/acc/createbusinessclassofvendor/get-headofvendordata') }}",

                method: "POST",

                data: {

                    'company_code': company_code,

                    'head_of_vendor_code': head_of_vendor_code,

                    'group_of_vendor_code': group_of_vendor_code,

                    'vendor_type_code': vendor_type_code,

                    'vendor_business_class_code': vendor_business_class_code,

                    'vendor_business_class': vendor_business_class,

                },

                success: function(data) {

                    $('#head_of_vendor_title').val(data.response.headofvendor_title);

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



 

 //Get Group Of Vendor code and check duplicate

 $("#check_group_of_vendor_code").change(function(e) {

            e.preventDefault();

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            var company_code = $('#check_company_code').val();

            var head_of_vendor_code = $('#check_head_of_vendor_code').val();

            var group_of_vendor_code = $('#check_group_of_vendor_code').val();

            var vendor_type_code = $('#check_vendor_type_code').val();

            var vendor_business_class_code = $('#check_vendor_business_class_code').val();

            var vendor_business_class = $('#check_vendor_business_class').val();



            $.ajax({

                url: "{{ url('/acc/createbusinessclassofvendor/get-groupofvendordata') }}",

                method: "POST",

                data: {

                    'company_code': company_code,

                    'head_of_vendor_code': head_of_vendor_code,

                    'group_of_vendor_code': group_of_vendor_code,

                    'vendor_type_code': vendor_type_code,

                    'vendor_business_class_code': vendor_business_class_code,

                    'vendor_business_class': vendor_business_class,

                },

                success: function(data) {

                    $('#group_of_vendor_title').val(data.response.groupofvendor_title);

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



        //Get Vendor Type code and check duplicate

 $("#check_vendor_type_code").change(function(e) {

            e.preventDefault();

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            var company_code = $('#check_company_code').val();

            var head_of_vendor_code = $('#check_head_of_vendor_code').val();

            var group_of_vendor_code = $('#check_group_of_vendor_code').val();

            var vendor_type_code = $('#check_vendor_type_code').val();

            var vendor_business_class_code = $('#check_vendor_business_class_code').val();

            var vendor_business_class = $('#check_vendor_business_class').val();



            $.ajax({

                url: "{{ url('/acc/createbusinessclassofvendor/get-vendortypedata') }}",

                method: "POST",

                data: {

                    'company_code': company_code,

                    'head_of_vendor_code': head_of_vendor_code,

                    'group_of_vendor_code': group_of_vendor_code,

                    'vendor_type_code': vendor_type_code,

                    'vendor_business_class_code': vendor_business_class_code,

                    'vendor_business_class': vendor_business_class,

                },

                success: function(data) {

                    $('#vendor_type_code_title').val(data.response.vendortype_title);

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







        $('#check_vendor_type_code').keyup(function(e) {

            checkduplicatedata();

        });



        $('#check_vendor_type').keyup(function(e) {

            checkduplicatedata();

        });



        function checkduplicatedata() {



            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            var company_code = $('#check_company_code').val();

            var head_of_vendor_code = $('#check_head_of_vendor_code').val();

            var group_of_vendor_code = $('#check_group_of_vendor_code').val();

            var vendor_type_code = $('#check_vendor_type_code').val();

            var vendor_business_class_code = $('#check_vendor_business_class_code').val();

            var vendor_business_class = $('#check_vendor_business_class').val();

            $.ajax({

                url: "{{ url('/acc/createbusinessclassofvendor/check-duplicatedata') }}",

                method: "POST",

                data: {

                    'company_code': company_code,

                    'head_of_vendor_code': head_of_vendor_code,

                    'group_of_vendor_code': group_of_vendor_code,

                    'vendor_type_code': vendor_type_code,

                    'vendor_business_class_code': vendor_business_class_code,

                    'vendor_business_class': vendor_business_class,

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