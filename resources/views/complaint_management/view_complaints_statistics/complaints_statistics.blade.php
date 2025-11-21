@extends('layout.main')
@section('title','Complaints Statistics')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Complaints Statistics</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Complaint Type List</li>
{{--                    <a href="{{route('complaint-type-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Complaint Type</a>--}}

                </ol>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6 mb-3">
            <form action="{{route('searchComplian')}}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" placeholder="Search Complain By Complain Number Or By User ID">
                    <div style="border: 1px solid;" class="input-group-append">
                        <button style="width: 100px;" class="btn btn-secondary" type="submit">
                            <i class="fa fa-search"></i>
                        </button>

                    </div>
                    <a href="{{route('complaints-statistics')}}" style="{{isset($_GET['keyword']) ? 'display: block;': 'display: none;'}}" class="btn btn-primary float-right ml-3"  >Back To List</a>

                </div>
            </form>
        </div>

        <div class="col-md-6" style="">
        </div>
    </div>
    <div class="row">

        <!-- .col -->
        @foreach($complaint_list as $key => $val)

            @php

                $image = '';
                if ($val->ticket_owner_type == 'Student'  ){
                  $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                                        ->where('student_id', '=', $val->ticket_owner_id)
                                        ->first();

                  isset($image_blob) ? $image = $image_blob->pic : '';

                }


                if ($val->ticket_owner_type == 'Employee'){
                  $emp_image_blob = \Illuminate\Support\Facades\DB::table('employees_pictures')
                                        ->where('emp_id', '=', $val->ticket_owner_id)
                                        ->first();
                   //dd($emp_image_blob->pic);
                  isset($emp_image_blob) ? $image = $emp_image_blob->pic : '';

                }



               $num_of_days = '';
               if ($val->ticket_date == null || $val->ticket_date == (null)) {
                   $num_of_days = '-';
               }
               else {
                   $date = date('Y-m-d', strtotime($val->ticket_date));
                   $num_of_days = now()->diffInDays(Carbon\Carbon::parse($date));

               }


            @endphp
        <div class="col-md-6">
            <div class="card card-body">
                <div class="row align-items-center">
                    <div class="col-md-4 col-lg-3 text-center">
{{--                        {{$image_blob}}--}}
                        @php
                        if (isset($image) && $image) {
                        @endphp
                        <img src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}" style="width: 90px!important;height: 90px!important;" alt="user" class="img-circle img-fluid">
                        @php
                        } else {
                        @endphp
                        <img src="{{asset('public/assets/images/icon/user-avatar.png')}}" style="width: 90px!important;height: 90px!important;" alt="user" class="img-circle img-fluid">

                        @php
                        }
                        @endphp
                    </div>

                    <div class="col-md-8 col-lg-9">
                        <h5 class="box-title m-b-0" style="border-bottom:2px solid #b8b5b5;padding: 2px 0px;color: #258bed; font-weight:700;">
                            <a style="cursor: pointer" onclick="ticketActivity({{json_encode($val)}}, {{($num_of_days) == '-' ? '"-"' : $num_of_days}})">Ticket # {{$val->ticket_no}} - {{$val->subject}}</a> </h5>
                        <h5 style="color: #981D2D;font-weight: 500;" class="mt-2" >Ticket By:{{$val->ticket_owner_name}}</h5>
                        <h5 style="color: #981D2D;font-weight: 500;" >Dated: {{isset($val->ticket_date)?date('d M Y',strtotime($val->ticket_date)):'-'}}</h5>
                        <h5 style="color: #981D2D;font-weight: 500;" >Dept: {{isset($val->department)?$val->department:'-'}}</h5>

                        <h5 style="color: #981D2D;font-weight: 500;" >Process:0 | LastAction:0 | Days:{{$num_of_days}}</h5>
                        <h6 style="color: #981D2D;font-weight: 500;">Ticket Owner Type: {{htmlspecialchars(strip_tags($val->ticket_owner_type))}}</h6>


{{--                            {{$val->description}}--}}

                            <!-- Example Start -->
                            <div class="m-more-less-content">
                                <span class="less">{{substr($val->description, 0, 50)}}</span>
                                <more />
                                <span class="more">{{$val->description}}</span>
                            </div>

                            @php
                                 if (isset($val->ticket_no)) {
                                            $std_attachments_get = DB::table('ticket_information')
                                                ->where('ticket_no', $val->ticket_no)
                                                ->first();
                                        }
                            @endphp

<table>
    <tbody>
   
        @if (isset($std_attachments_get->attachments) && isset($std_attachments_get))
            @php
                $attachments = json_decode($std_attachments_get->attachments);
                // var_dump($attachments);
            @endphp

            <tr>
                <th>Attachment</th>
            </tr>
            @foreach ($attachments as $item)
                <tr>
                    @php
                        $extension = explode('.', $item);
                        $projectUrl = env('PROJECT_URL'); // Get the URL from the .env file

                        $url = $projectUrl . '/public/students/complaint/' . $val->ticket_owner_id . '/' . $item;
                    @endphp
                   
                    {{-- <input type="hidden" name="student_documents[]" value="{{ url('/').'/public/students/university/'.$student_id.'/'.$item }}"> --}}
                    @if (strcmp($extension[1], 'pdf') !== 0)
                        <td><a href="{{ $url }}"
                                target="_blank"><i class='fa fa-image'
                                    style='font-size:48px;'></i></a></td>
                    @else
                        <td><a href="{{ $url }}"
                                target="_blank"><i class='fas fa-file-pdf'
                                    style='font-size:48px;color:red'></i></a></td>
                    @endif


                </tr>
            @endforeach
        @endif


    </tbody>
</table>
                            <br/>

                            {{-- @if (auth()->user()->emp_id=="10362") --}}
                            
                            <form action="{{ url('complaint/tickets/transfer/store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="transfer_ticket_no" value="{{ $val->ticket_no }}">
                            <div class="row">
                                <div class="col-md-6">
                                                    <label for="">Complaint Category</label>
                                                    <div class="form-group">
                                                        @php
                                                            $type = DB::table('complaint_types')->distinct()->get('complaint_category');
                                                        @endphp
                                                        <select class="custom-select form-control " required id="search-button" name="complaint_category">
                                                            <option value="">--- Choose ---</option>
                                                            @foreach($type as $kes => $types)
                                                            <option value="{{$types->complaint_category}}">{{$types->complaint_category}}</option>
                                                            @endforeach
                                                        </select>
                                                       
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="">Complaint Type</label>
                                                    <div class="form-group">
                                                        <select class="custom-select form-control" required  id="sel_user" name="complaint_type_id">
                                                        <option value="">- Select -</option>
                                                        </select>
                                                       
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <label for="transfer_description" class="form-control-label mt-2">Description</label>
                                                    <textarea class="form-control" name="transfer_description" id="transfer_description" rows="6"></textarea>
                                                </div>
                            </div>
                            <button class="btn-success ticket_submit_btn" type="submit" id="B64416685399481368"><span class="t-Button-label">Transfer Ticket </span></button>

                        </form>
                            {{-- @endif --}}
                            <br/>
{{--                            <h6 style="color: #981D2D;font-weight: 500;">Agents: {{$val->agents}}</h6>--}}

{{--                        <button class="btn btn-primary action-complaint" type="button" onclick="ticketActivity({{json_encode($val)}}, {{($num_of_days) == '-' ? '"-"' : $num_of_days}})" >Action</button>--}}
                    
</div>
                </div>
            </div>
        </div>
        @endforeach
        <!-- /.col -->

    </div>
    <div class="row">
        <div class="col-md-6"></div>
        <div class="col-md-6">
            <div style="display: inline-block;float: right;">
                {!! $complaint_list->links() !!}
            </div>
        </div>
    </div>

                <!-- sample modal content -->
                <div class="modal bs-example-modal-lg" id="responsive-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myLargeModalLabel">Ticket Action</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            </div>
                            <div class="modal-body">

                                <div class="row">

                                    <div class="col-md-12" style="border-bottom: 2px solid #dddddd;">
                                        <h5 class="box-title m-b- ticket_no" style="display: inline-block;border-bottom:2px solid #b8b5b5;padding: 2px 0px;color: #258bed; font-weight:700;">Ticket # </h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="mt-2 ticket_by" ></h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="ticket_date"></h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="ticket_dept"></h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="ticket_cell_num"></h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="campus"></h5>
                                        <h5 style="color: #981D2D;font-weight: 500;" class="noOfDays"></h5>
                                        <h6 style="color: #981D2D;font-weight: 500;" class="ticket_owner_type">Ticket Owner Type: Student</h6>
{{--                                        <h6 style="color: #981D2D;font-weight: 500;" class="ticket_agent">Agents: Syed Muhammad Waleed</h6>--}}
                                        <p class="ticket_desc"></p>
                                    </div>


                                </div>

                                <div style="text-align: center">
{{--                                    <iframe  src="https://giphy.com/embed/KG4PMQ0jyimywxNt8i" width="480" height="480" frameBorder="0" class="giphy-embed" allowFullScreen></iframe>--}}
                                    <img id="loader_c" src="{{url('/public/assets/images/loader_gif.gif')}}" alt="">
                                </div>

                                <ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="history-tab" data-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="true">Ticket History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="approval-tab" data-toggle="tab" href="#approval" role="tab" aria-controls="approval" aria-selected="false">Approval</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Resolve</a>
                                    </li>
                                </ul>

                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="history" role="tabpanel" aria-labelledby="history-tab">
                                        <div id="ticket_history">

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <div class="row">
                                            <h3 class="ml-2 mt-2">Close Ticket</h3>
                                            <div class="col-md-12">
                                                <form action="{{route('resolveRequest')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="ticket_no" class="ticket_no_value">
                                                    <label for="description" class="form-control-label mt-2">Description</label>
                                                    <textarea class="form-control" name="description" id="description"  rows="6"></textarea>
                                                    <button class="btn btn-success float-right mt-2" type="Submit">Approve</button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="approval" role="tabpanel" aria-labelledby="approval-tab">
                                        <div class="row">
                                            <h3 class="ml-2 mt-2">Approve Ticket</h3>
                                            <div class="col-md-12">
                                                <form action="{{route('approveRequest')}}" method="POST">
                                                    @csrf
                                                    <label for="agents" class="form-control-label mt-2">Select Agent</label>
                                                    <select name="agents" id="agents" name="agents" class="form-control"></select>
                                                    <input type="hidden" name="ticket_no" class="ticket_no_value">
                                                    <label for="description" class="form-control-label mt-2">Description</label>
                                                    <textarea class="form-control" name="description" id="description"  rows="6"></textarea>
                                                    <button class="btn btn-success float-right mt-2" type="Submit">Approve</button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>




@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <script>

function getFormattedDate(date) {
    var year = date.getFullYear();

    var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    var month = monthNames[date.getMonth()];

    var day = date.getDate().toString();
    day = day.length > 1 ? day : '0' + day;

    return day + '-' + month + '-' + year;
}
            function ticketActivity(data, no_ofDays) {
                $('#agents').html('');
                $('#ticket_history').html('');
                $('#responsive-modal').modal('show');
                // let ticket = JSON.parse(data)
                // console.log(data)
                console.log(data)
                $('.ticket_no').html('Ticket # '+data.ticket_no+' - '+ data.subject);
                $('.ticket_by').html('Ticket By: '+data.ticket_owner_name);
                let date = new Date((new Date(data.ticket_date)).toDateString())

                $('.ticket_date').html('Dated: '+getFormattedDate(date));
                $('.ticket_dept').html('Dept: '+data.department);
                $('.noOfDays').html('Delay: '+no_ofDays);
                $('.ticket_owner_type').html('Ticket Owner Type: '+data.ticket_owner_type);
                // $('.ticket_agent').html('Ticket Agent: '+data.agents);
                $('.ticket_owner_name').html('Ticket Owner: '+data.ticket_owner_name);
                $('.ticket_desc').html('Description: '+data.description);

                $('.ticket_no_value').val(data.ticket_no);
                $('.agent_id').val(data.agent_id);

                $.ajax({
                    type: "GET",
                    url: '{{route("getCampusName")}}',
                    data: {ticket_owner_id: data.ticket_owner_id, ticket_owner_type: data.ticket_owner_type},
                    success: function (response) {
                        json_res = JSON.parse(response);
                        $('.ticket_cell_num').html('Cell No: '+json_res[0]['cell_no']);
                        $('.campus').html('Campus: '+json_res[0]['project']);

                        // console.log(json_res)
                        // console.log(json_res[0]['project'])
                        // console.log(json_res[0]['cell_no'])
                    }
                });

                $.ajax({
                    type: "GET",
                    url: '{{route("getActionHistory")}}',
                    data: {ticket_no: data.ticket_no},
                    beforeSend: function(){
                        $('#loader_c').show();
                    },
                    complete: function(){
                        $('#loader_c').hide();
                    },
                    success: function (response) {
                        json_res = JSON.parse(response);
                        $html = '';
                        for (var i = 0; i < json_res.length; ++i) {


                            $html +=  '<div class="row mt-5" style="border-bottom: 2px solid #d8d8d8;">';
                                $html +=  '<div class="col-md-10">';
                                $html +=   '<div class="d-flex">';
                                $html +=    '<i class="ti-user" style="height: 35px; width: 35px;background-color: #00A6C4;padding: 10px;border-radius: 20px;color: white;"></i>';
                                $html += '<div class="ml-2 mt-2">';
                                $html +=     '<p style="line-height: 0;">';
                                $html += json_res[i]['description'];
                                $html += '</p>';
                                $html += '<p style="line-height: 0;">';
                                $html += json_res[i]['processing_type'];
                                $html += '</p>';
                                $html += '<p style="line-height: 0;">';
                                $html += json_res[i]['emp_name'];
                                $html +='</p>';
                                $html += '</div>';
                                $html += '</div>';
                                $html += '</div>';
                                $html += '<div class="col-md-2">';
                                $html += '<div style="text-align: center;background: #cecdcd;display: inline-block;padding: 0px 10px;color: #848484;">';
                                $html += '<div>';
                            let date = new Date((new Date(json_res[i]['processing_date'])).toDateString())

                            $html += getFormattedDate(date);
                                $html += '</div>';
                                $html += '<div>';
                                $html += json_res[i]['processing_time'];
                                $html += '</div>';
                                $html += '</div>';
                                $html += '</div>';
                                $html += '</div>';
                        }
                        $('#ticket_history').append($html);
                        //
                        // console.log(response)
                        // console.log(json_res[0]['project'])
                        // console.log(json_res[0]['cell_no'])
                    }
                });

                $.ajax({
                    type: "GET",
                    url: '{{route("getAgents")}}',
                    data: {complaint_type_id: data.complaint_type_id},
                    success: function (response) {
                        json_res = JSON.parse(response);

                        $html = '';
                        $html += '<option value="0" >';
                        $html += 'Select Agent';
                        $html += '</option>';

                        for (var i = 0; i < json_res.length; ++i) {
                            $html += '<option value="'+json_res[i]['emp_id']+'">'
                            $html += json_res[i]['emp_name']
                            $html += '</option>'
                        }
                        $('#agents').append($html);
                    }
                });
            }



            $(document).ready(function(){

                $(".m-more-less-content .m-show-more").click(function(){
                    $(this).parent().addClass("m-display-more");
                });
                $(".m-more-less-content .m-show-less").click(function(){
                    $(this).parent().removeClass("m-display-more");
                });

                $(".m-more-less-content").each(function (i, e){
                    var html = $(e).html();
                    console.log(html);
                    var contentArray = html.split("<more>");
                    console.log(contentArray);
                    if (contentArray.length == 2) {
                        html = contentArray[0] + '<span class="m-show-more"></span><span class="m-more-text">' + contentArray[1] + '</span><span class="m-show-less"></span>';
                        console.log(html);
                        $(e).html(html);
                        $(e).find(".m-show-more").click(function(){
                            $(this).parent().addClass("m-display-more");
                            $(this).parent().find(".less").css("display","none");

                        });
                        $(e).find(".m-show-less").click(function(){
                            $(this).parent().removeClass("m-display-more");
                            $(this).parent().find(".less").css("display","inline-block");

                        });
                    }
                });
            });

            $(document).on('change', '#search-button', function () {
            complaint_category=$(this).val();
            $.ajax({
                type: "get",
                url: '{{route("complainttypes")}}',
                data: {
                        complaint_category: complaint_category,
                    },
                success: function (response) {
                    var html = '';
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        $("#sel_user").append("<option value='"+v.complaint_type_id+"'>"+v.complaint_type+"</option>");
                    })
                }
            });
        });
    </script>
@endsection
