@extends('layout.finance_main')
@section('title','Create Particulars for Report Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Particulars for Report Class</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('particularsforreportclass-list')}}">Particulars for Report Class List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('particularsforreportclass-store')}}">
                                @CSRF
                                <div class="row">
                                    <div class="col-md-5" >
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
                                            <label>Define Particulars for Report Class Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_particulars_code" name="particulars_code" placeholder="Define Particulars for Report Class Code" required>
                                            </div>
                                            <div class="text-danger" id="particulars_code_error" ></div>
                                            @if( $errors->first('particulars_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('particulars_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Particulars for Report Class</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_particulars_class" name="particulars_class" placeholder="Define Particulars for Report Class" required>
                                            </div>
                                            <div class="text-danger" id="particulars_class_error" ></div>
                                            @if( $errors->first('particulars_class') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('particulars_class') }}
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
                            <th>Company</th>
                            <th>Particulars Code</th>
                            <th>Particulars Class</th>
                            <th>Created at</th>
                            <th>Status</th>
                            {{-- <th>Edit</th> --}}
                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $row )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->company}}</td>
                                <td>{{$row->particulars_code}}</td>
                                <td>{{$row->particulars_class}}</td>
                                <td>{{$row->created_at}}</td>
                                <td>{{ $row->status }}</td>
                                {{-- <td><a href="{{route('particularsforreportclass-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
            var particulars_code = $('#check_particulars_code').val();
            var particulars_class = $('#check_particulars_class').val();
            $.ajax({
                url: "{{url('/acc/particularsforreportclass/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'particulars_code':particulars_code,
                    'particulars_class':particulars_class,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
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
        // $("#check_chart_of_acc_id").change(function (e) { 
        //  e.preventDefault();
        //  $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     var account_id = $(this).val();
        //     var company_code = $('#check_company_code').val();
        //     $.ajax({
        //         url: "{{url('/acc/assigntocompany/get-accounttitlebyid')}}",
        //         method: "POST",
        //         data: {
        //             'account_id':account_id,
        //             'company_code':company_code
        //         },
        //         success: function (data) {
        //             $('#chart_of_acc_title').val(data.response.acc_title);
        //             if(data.response.duplicate_error==1) {
        //                 $('#duplicate_error').show();
        //                 $('#submitBtn').attr('disabled',true);
        //             }else{
        //                 $('#duplicate_error').hide();
        //                 $('#submitBtn').attr('disabled',false);
        //             }
        //         }
        //     });
        // })

    </script>


<script>
    //Check Head Chart of Account ID
    $("#check_particulars_code").on("keyup",function (){
        checkparticulars_code_class();
    })

    //Check Head Chart of Account Title
    $("#check_particulars_class").on("keyup",function (){
        checkparticulars_code_class();
    })
    
    function checkparticulars_code_class(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var particulars_code = $('#check_particulars_code').val();
        var particulars_class = $('#check_particulars_class').val();
        var company_code = $('#check_company_code').val();
        $.ajax({
            url: "{{url('/acc/particularsforreportclass/check-particularsforreportclassdata')}}",
            method: "POST",
            data: {
                'particulars_code':particulars_code,
                'particulars_class':particulars_class,
                'company_code':company_code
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