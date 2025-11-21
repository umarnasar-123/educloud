@extends('layout.finance_main')
@section('title','Create GL Accounts Nature')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create GL Accounts Nature</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('glaccnature-list')}}">GL Accounts Nature List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('glaccnature-store')}}">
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
                                            <label>Chart Of Account ID</label>
                                            <div class="input-group mb-3">
                                               {{-- <input type="text" id="chart_of_acc_id_show" class="form-control" disabled> --}}
                                               {{-- <input type="hidden" name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control"> --}}
                                               <select name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control getchartofaccbycompanyid select2">
                                                <option value="" selected>Select</option>
                                            </select>
                                               @if( $errors->first('chart_of_acc_id') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('chart_of_acc_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Chart Of Account Title</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="chart_of_acc_title_show" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>GL Accounts Nature Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="gl_acc_nature_code" id="check_gl_acc_nature_code" class="form-control" required>
                                            </div>
                                            @if( $errors->first('gl_acc_nature_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_nature_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>GL Accounts Nature</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="gl_acc_nature" id="check_gl_acc_nature" class="form-control" required>
                                            </div>
                                            @if( $errors->first('gl_acc_nature') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_nature') }}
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
                         <th>Chart Of Account ID</th>
                         <th>Gl Account Nature Code</th>
                         <th>Gl Account Nature</th>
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
                             <td>{{$data->chart_of_acc_id}}</td>
                             <td>{{$data->gl_acc_nature_code}}</td>
                             <td>{{$data->gl_acc_nature}}</td>
                             <td>{{$data->created_at}}</td>
                             <td>{{ $data->status }}</td>
                             {{-- <td><a href="{{route('glaccnature-edit')}}?id={{base64_encode($data->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
            var gl_acc_nature = $('#check_gl_acc_nature').val();
            $.ajax({
                url: "{{url('/acc/glaccnature/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'chart_of_acc_id':chart_of_acc_id,
                    'gl_acc_nature_code':gl_acc_nature_code,
                    'gl_acc_nature':gl_acc_nature,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    // $('#chart_of_acc_id_show').val(data.response.chartof_acc_id);
                    // $('#check_chart_of_acc_id').val(data.response.chartof_acc_id);
                    // $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
                    //NEW 
                    $('.getchartofaccbycompanyid').empty();
                    $('#chart_of_acc_title_show').val('');
                    $('.getchartofaccbycompanyid').append('<option value="">Select</option>');
                    $.each(data.response.assign_chart_of_acc_to_company_list,function(index,chartofaccs){
                    $('.getchartofaccbycompanyid').append('<option value="'+chartofaccs.acc_id+'">'+chartofaccs.acc_id+' ('+chartofaccs.acc_title+')'+'</option>');
                    })
                    //NEW 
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

        //Get Chart of Account title by id and check duplicate
        $("#check_chart_of_acc_id").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
            var gl_acc_nature = $('#check_gl_acc_nature').val();
            $.ajax({
                url: "{{url('/acc/glaccnature/get-chartofacctitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'chart_of_acc_id':chart_of_acc_id,
                    'gl_acc_nature_code':gl_acc_nature_code,
                    'gl_acc_nature':gl_acc_nature,
                },
                success: function (data) {
                    $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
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

        // Check Duplicate Data Input
        $('#check_gl_acc_nature_code').keyup(function (e) { 
            check_duplicate_data_oninput();
        });

        $('#check_gl_acc_nature').keyup(function (e) { 
            check_duplicate_data_oninput();
        });

        function check_duplicate_data_oninput() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
            var gl_acc_nature = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{url('/acc/glaccnature/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'chart_of_acc_id':chart_of_acc_id,
                    'gl_acc_nature_code':gl_acc_nature_code,
                    'gl_acc_nature':gl_acc_nature,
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