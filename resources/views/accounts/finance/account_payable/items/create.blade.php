@extends('layout.finance_main')
@section('title','Create Items')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Items</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('items-list')}}">Items List</a></li>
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

        @if (session()->has('errors_show'))
        <div class="alert alert-danger">
            {{ session()->get('errors_show') }}
        </div>
        @endif

        @if (session()->has('errors_show2'))
        <div class="alert alert-danger">
            {{ session()->get('errors_show2') }}
        </div>
        @endif

        <div class="card">
           
            <div class="card-body p-b-0">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active"  role="tabpanel">
                        <div class="p-20">
                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('items-store')}}">
                                @CSRF

                               
                                <div class="row">
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Company Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list=DB::table('acc_companies')->get();
                                                @endphp                        
                                                <select name="assign_company" id="check_company_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('assign_company') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_company') }}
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
                                            <label>Select Sub Gl Account Code</label>
                                            <div class="input-group mb-3">
                                                <select name="sub_gl_acc_code" id="check_sub_gl_acc_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('sub_gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('sub_gl_acc_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Sub Gl Account</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="sub_gl_acc_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Head Of Item Code</label>
                                            <div class="input-group mb-3">
                                                <select name="head_of_item_code" id="check_head_of_item_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('head_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Item</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="head_of_item_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>
                                  
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Head Of Item Type Code</label>
                                            <div class="input-group mb-3">
                                                <select name="head_of_item_type_code" id="check_head_of_item_type_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('head_of_item_type_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_type_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Item Type</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="head_of_item_type_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Group Of Item Code</label>
                                            <div class="input-group mb-3">
                                                <select name="group_of_item_code" id="check_group_of_item_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('group_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_of_item_code') }}
                                                    </div>
                                            @endif
                                        </div>
                                    </div>


                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Group Of Item</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="group_of_item_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Measurement of Unit code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $measure = DB::table('acc_measurement_of_unit')
                                                        // ->where('assign_company', $data->assign_company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="measurement_of_unit_code" id="measurement_of_unit_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select Measurement of Unit code</option>
                                                    @foreach ($measure as $item)
                                                        <option value="{{ $item->measurement_of_unit_code }}"
                                                             >
                                                            {{ $item->measurement_of_unit . ' (' . $item->measurement_of_unit_code . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('measurement_of_unit_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('measurement_of_unit_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Items Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" value="{{ $id }}" id="check_item_code" name="item_code" placeholder="Items Code It will be created auto" readonly>
                                            </div>
                                            {{-- @if( $errors->first('item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('item_code') }}
                                                    </div>
                                            @endif --}}
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Items</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_item" name="item" placeholder="Items" required>
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('item') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('item') }}
                                                    </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Open Qty</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control" min="0" name="open_qty" placeholder="Open Qty" >
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('open_qty') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('open_qty') }}
                                                    </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Total Qty</label>
                                            <div class="input-group mb-3">
                                                <input type="number" min="0" class="form-control" name="qty" placeholder="Total Qty" >
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('qty') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('qty') }}
                                                    </div>
                                            @endif
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                <a href="{{route('items-list')}}" class="btn btn-success mr-2">back</a>

                            </form>
                           
                        </div>
                <div class="table-responsive m-t-40">

                        <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>SNO</th>
                            <th>Assign Company</th>
                            <th>Sub Gl Account</th>
                            <th>Head Of Items</th>
                            <th>Head Of Items Type</th>
                            <th>Group Of Items</th>
                            <th>Items Code</th>
                            <th>Items</th>
                            <th>Open Qty</th>
                            <th>Total Qty</th>
                            <th>Created at</th>
                            <th>Status</th>
                            {{-- <th>Edit</th> --}}

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ($data_list as $key => $row )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->assign_company}}</td>
                                <td>{{$row->sub_gl_acc_code}} ({{$row->sub_gl_acc}})</td>
                                <td>{{$row->head_of_item_code}} ({{$row->head_of_item}})</td>
                                <td>{{$row->head_of_item_type_code}} ({{$row->head_of_item_type}})</td>
                                <td>{{$row->group_of_item_code}} ({{$row->group_of_item}})</td>
                                <td>{{$row->item_code}}</td>
                                <td>{{$row->item}}</td>
                                <td>{{$row->open_qty}}</td>
                                <td>{{$row->qty}}</td>
                                <td>{{$row->created_at}}</td>
                                <td>{{ $row->status }}</td>
                                {{-- <td><a href="{{route('items-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
</div>

@endsection

@section('script')
    <script>
        //Get Company title by code and check duplicate

        $('#example23').DataTable({
            responsive: true,
            dom: 'Blfrtip',
           
        });

        $('#check_group_of_item_code').change(function() {
            var selectedOption = $(this).find(':selected');
            var groupTitlesst = selectedOption.text().trim().split('-')[0].trim();
            $('#group_of_item_title').val(groupTitlesst).prop('disabled', true);
        });
   
        $("#check_company_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var group_of_item_code = $('#check_group_of_item_code').val();
            var item_code = $('#check_item_code').val();
            var item = $('#check_item').val();
            $.ajax({
                url: "{{url('/acc/payable/items/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'sub_gl_acc_code':sub_gl_acc_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'group_of_item_code':group_of_item_code,
                    'item_code':item_code,
                    'item':item,
                },
                success: function (data) {
                $('#head_of_item_title').val('');
                $('#head_of_item_type_title').val('');
                $('#group_of_item_title').val('');
                $('#company_title').val(data.response.company_title);
                $('#check_sub_gl_acc_code').html(data.response.sub_gl_acc_dropdown);
                $("#check_head_of_item_code").html(data.response.head_of_item_dropdown);
                $("#check_head_of_item_type_code").html(data.response.head_of_item_type_dropdown);
                $("#check_group_of_item_code").html(data.response.group_of_items_dropdown);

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

        //Get Sub GL Account by id and check duplicate
        $("#check_sub_gl_acc_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var group_of_item_code = $('#check_group_of_item_code').val();
            var item_code = $('#check_item_code').val();
            var item = $('#check_item').val();
            $.ajax({
                url: "{{url('/acc/payable/items/get-subglacctitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'sub_gl_acc_code':sub_gl_acc_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'group_of_item_code':group_of_item_code,
                    'item_code':item_code,
                    'item':item,
                },
                success: function (data) {
                $('#sub_gl_acc_title').val(data.response.sub_gl_acc_title);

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

        //Get Head of Item title by id and check duplicate
        $("#check_head_of_item_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var group_of_item_code = $('#check_group_of_item_code').val();
            var item_code = $('#check_item_code').val();
            var item = $('#check_item').val();
            $.ajax({
                url: "{{url('/acc/payable/items/get-headofitemtitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'sub_gl_acc_code':sub_gl_acc_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'group_of_item_code':group_of_item_code,
                    'item_code':item_code,
                    'item':item,
                },
                success: function (data) {
                $('#head_of_item_title').val(data.response.head_of_item_title);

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



        //Get Head of Item Type title by id and check duplicate
        $("#check_head_of_item_type_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var group_of_item_code = $('#check_group_of_item_code').val();
            var item_code = $('#check_item_code').val();
            var item = $('#check_item').val();
            $.ajax({
                url: "{{url('/acc/payable/items/get-headofitemtypetitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'sub_gl_acc_code':sub_gl_acc_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'group_of_item_code':group_of_item_code,
                    'item_code':item_code,
                    'item':item,
                },
                success: function (data) {
                $('#head_of_item_type_title').val(data.response.head_of_item_type_title);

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

    </script>


<script>
    //Check Head Chart of Account ID
    // $("#check_group_of_item_code").on("keyup",function (){
    //     checkduplicatedata();
    // })

    //Check Head Chart of Account Title
    $("#check_group_of_item").on("keyup",function (){
        checkduplicatedata();
    })
    
    function checkduplicatedata(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
            var company_code = $('#check_company_code').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var group_of_item_code = $('#check_group_of_item_code').val();
            var item_code = $('#check_item_code').val();
            var item = $('#check_item').val();
        $.ajax({
            url: "{{url('/acc/payable/items/check-itemsdata')}}",
            method: "POST",
            data: {
                    'company_code':company_code,
                    'sub_gl_acc_code':sub_gl_acc_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'group_of_item_code':group_of_item_code,
                    'item_code':item_code,
                    'item':item,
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