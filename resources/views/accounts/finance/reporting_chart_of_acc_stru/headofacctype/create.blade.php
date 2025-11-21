@extends('layout.finance_main')
@section('title','Head Of Account Type List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Head Of Account Type</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('headofacctype-list')}}">Head Of Account Type List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('headofacctype-store')}}">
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
                                            @if( $errors->first('company') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('company') }}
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
                                            <label>Select Head of Account Code</label>
                                            <div class="input-group mb-3">
                                                                      
                                                <select name="head_of_acc" id="check_assign_head_acc" class="form-control select2" required>
                                                <option value="">Select</option>
                                                       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="head_of_acc_error" ></div>
                                            @if( $errors->first('head_of_acc') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_acc') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head of Account Title</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="head_of_acc_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head of Account Type Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="head_of_acc_type_code" id="check_head_of_acc_type_code" class="form-control" required>
                                            </div>
                                            @if( $errors->first('head_of_acc_type_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_acc_type_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head of Account Type</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="head_of_acc_type" id="check_head_of_acc_type" class="form-control" required>
                                            </div>
                                            @if( $errors->first('head_of_acc_type') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_acc_type') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                        </div>

                        <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                     <thead>
                     <tr>
                         <th>SNO</th>
                         <th>Company Code</th>
                         <th>Head Of Account</th>
                         <th>Head Of Account Type Code</th>
                         <th>Head Of Account Type</th>
                         <th>Created at</th>
                         <th>Status</th>
                         {{-- <th>Edit</th> --}}

                     </tr>
                     </thead>
                     <tbody>

                     @foreach ( $data_list as $key => $data )
                         <tr>
                             <td>{{++$key}}</td>
                             <td>
                                 {{ $data->company }}
                                 {{-- @php
                                 $get_company_title=DB::select("select * from acc_companies where company_code='".$data->company."'");
                                 if ($get_company_title) {
                                     $company_title=$get_company_title[0]->company_name;
                                 } else {
                                     $company_title="";
                                 }
                                 @endphp
                                 {{$company_title}} --}}
                             </td>
                             <td>
                                 @php
                                 $get_headofacc_title=DB::select("select * from acc_head_of_accounts where head_acc_code='".$data->head_of_acc."'");
                                 if ($get_headofacc_title) {
                                     $headofacc_title=$get_headofacc_title[0]->head_acc;
                                 } else {
                                     $headofacc_title="";
                                 }
                             @endphp
                                 {{ $data->head_of_acc }}-{{$headofacc_title}}
                             </td>
                             <td>{{ $data->head_of_acc }}-{{$data->head_of_acc_type_code}}-{{$data->head_of_acc_type}}</td>
                             <td>{{$data->head_of_acc_type}}</td>
                             <td>{{$data->created_at}}</td>
                             <td>{{ $data->status }}</td>
                             {{-- <td><a href="{{route('headofacctype-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
            var head_of_acc_type = $('#check_head_of_acc_type').val();
            var head_of_acc_type_code = $('#check_head_of_acc_type_code').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofacctype/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'head_of_acc_type_code':head_of_acc_type_code,
                    'head_of_acc_type':head_of_acc_type,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_assign_head_acc").html(data.response.headofacc_dropdown);
                    $('#head_of_acc_title').val('');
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

        //Get Head of Account by code and check duplicate

        $("#check_assign_head_acc").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var head_of_acc_type = $('#check_head_of_acc_type').val();
            var head_of_acc_type_code = $('#check_head_of_acc_type_code').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofacctype/get-headofaccdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'head_of_acc_type_code':head_of_acc_type_code,
                    'head_of_acc_type':head_of_acc_type,
                },
                success: function (data) {
                    $('#head_of_acc_title').val(data.response.headofacc_title);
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

        $('#check_head_of_acc_type_code').keyup(function (e) { 
            checkduplicatedata_forheadofacctype();
        });

        $('#check_head_of_acc_type').keyup(function (e) { 
            checkduplicatedata_forheadofacctype();
        });

        function checkduplicatedata_forheadofacctype() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var head_of_acc_type = $('#check_head_of_acc_type').val();
            var head_of_acc_type_code = $('#check_head_of_acc_type_code').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofacctype/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'head_of_acc_type_code':head_of_acc_type_code,
                    'head_of_acc_type':head_of_acc_type,
                },
                success: function (data) {
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        }

        $(".alert-success").delay(2000).slideUp(300);

    </script>
@endsection