@extends('layout.finance_main')
@section('title','Create Assign Particulars to Report Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Assign Particulars to Report Class</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('assignparticularstoreportclass-list')}}">Create Assign Particulars to Report Class List</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">

        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif

        {{-- @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif --}}

        <div class="card">

            <div class="card-body p-b-0">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active"  role="tabpanel">
                        <div class="p-20">
                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('assignparticularstoreportclass-store')}}">
                                @CSRF
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Company Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list=DB::table('acc_companies')->get();
                                                @endphp                        
                                                <select name="company" id="check_company_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('company_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('company_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Company Title</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="company_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Report Class Code</label>
                                            <div class="input-group mb-3">
                                                                      
                                                <select name="report_class" id="check_report_class" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($reportclass_list as $item)
                                                <option value="{{ $item->define_class_code }}">{{ $item->define_class_code . ' (' . $item->define_class .')' }}</option>
                                                @endforeach        --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="report_class_error" ></div>
                                            @if( $errors->first('report_class') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('report_class') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Report Class</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="report_class_show" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Assign Particulars</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="assign_particulars" id="check_assign_particulars" class="form-control" required>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Assign Particulars Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    // $assign_particulars_list=DB::table('acc_particulars_for_report_class')->where('status','Active')->get();
                                                @endphp                        
                                                <select name="assign_particulars" id="check_assign_particulars" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($assign_particulars_list as $item)
                                                <option value="{{ $item->particulars_code }}">{{ $item->particulars_code . ' (' . $item->particulars_class .')' }}</option>
                                                @endforeach        --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="assign_particulars_error" ></div>
                                            @if( $errors->first('assign_particulars') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_particulars') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Assign Particulars</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="assign_particulars_show" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                        </div>
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>SNO</th>
                                <th>Company Code</th>
                                <th>Report Class Code</th>
                                <th>Assign Particulars Code</th>
                                <th>Assign Particulars</th>
                                <th>Created at</th>
                                <th>Status</th>
                                {{-- <th>Edit</th> --}}
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($data_list as $key => $row)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $row->company }}</td>
                                    <td>{{ $row->report_class }}</td>
                                    <td>{{ $row->assign_particulars }}</td>
                                    <td>
                                        @php
                                            $get_assignparticulars_title = DB::select("select * from acc_particulars_for_report_class where particulars_code='" . $row->assign_particulars . "'");
                                            if ($get_assignparticulars_title) {
                                                $assignparticulars_title = $get_assignparticulars_title[0]->particulars_class;
                                            } else {
                                                $assignparticulars_title = '';
                                            }
                                        @endphp
                                        {{ $assignparticulars_title }}
                                    </td>
                                    <td>{{ $row->created_at }}</td>
                                    <td>{{ $row->status }}</td>
                                    {{-- <td><a href="{{ route('assignparticularstoreportclass-edit') }}?id={{ base64_encode($row->id) }}"
                                            class="btn btn-primary">Edit</a></td> --}}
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
    <script>
        //Get Company title by code and check duplicate
   
        $("#check_company_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var report_class = $('#check_report_class').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_report_class").html(data.response.reportclass_dropdown);
                    $('#report_class_show').val('');
                    $("#check_assign_particulars").html(data.response.particulars_dropdown);
                    $('#assign_particulars_show').val('');
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })

        //Get Account title by id and check duplicate
        $("#check_report_class").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_class = $(this).val();
            var company_code = $('#check_company_code').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-reportclassdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#report_class_show').val(data.response.reportclass_title);
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })

        //NEW CHANGES
        //Get Assign Particulars by id and check duplicate
        $("#check_assign_particulars").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-asignparticularsdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#assign_particulars_show').val(data.response.assignparticulars_title);
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })
        //NEW CHANGES
            
        $(".alert-success").delay(2000).slideUp(300);

    </script>
@endsection