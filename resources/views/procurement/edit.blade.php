@extends('layout.main')
@section('title','Indent Request Edit')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Indent Request Edit</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Indent Request Edit</li>
                </ol>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h4>Request Details</h4>
                    <div class="table-responsive m-t-40">
                        <table class="table display table-bordered table-striped no-wrap">
                            <thead class="thead-dark">
                            <tr>
                                <th>Indent ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Indent Date</th>
                                <th>Request Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $key = 1;
                            @endphp

{{--                            {{$purchase_request}}--}}
{{--                            @foreach($indent as $item)--}}
                                <tr>
                                    {{--                           <td>{{$key++}}</td>--}}
                                    <td>{{$indent[0]->indent_id}}</td>
                                    <td>{{$indent[0]->ind_emp_name}}</td>
                                    <td>{{$indent[0]->dept_name}}</td>
                                    <td>{{date("d-M-Y",strtotime($indent[0]->ind_date))}}</td>
                                    <td>{{$indent[0]->status}}</td>
                                </tr>
{{--                            @endforeach--}}
                            </tbody>
                        </table>
                    </div>
{{--                    <form action="{{route('finApproval')}}" method="POST" style="{{$purchase_request[0]->finance_status == 1 ? 'display: none' : ''}}">--}}
{{--                        @csrf--}}
{{--                        <input type="hidden" name="id" value="{{$purchase_request[0]->id}}">--}}

{{--                        <button type="submit" class="btn btn-primary float-right mt-2">Finance Approve</button>--}}
{{--                    </form>--}}
                </div>
{{--                <div class="col-md-4">--}}
{{--                    <h4>Request Notes</h4>--}}
{{--                    <form action="{{route('noteStore')}}" method="POST">--}}
{{--                        @csrf--}}
{{--                        <input type="hidden" value="{{$purchase_request[0]->id}}" name="pr_id" >--}}
{{--                        <textarea name="note" class="form-control" id="" rows="3" required placeholder="Add Your Request Note"></textarea>--}}
{{--                        <div class="text-right">--}}
{{--                            <button type="submit" class="btn btn-primary">Submit</button>--}}
{{--                        </div>--}}
{{--                    </form>--}}
{{--                    <div style="display: block;height: 180px;margin-top: 20px;overflow-y: scroll;">--}}
{{--                        @foreach($purchase_request_notes as $item)--}}

{{--                        <div class="mt-3" style="background: #e0e0e0;padding: 5px 10px;border-radius: 10px;">--}}
{{--                            <span>{{$item->emp_name}}</span>--}}
{{--                            <hr style="margin-bottom: 0px!important; margin-top: 0px!important;">--}}
{{--                            <span>{{$item->note}}</span>--}}
{{--                        </div>--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="col-md-12">
                    <h4>Indent Requests</h4>
                    <div class="table-responsive m-t-40">
                        <table class="table display table-bordered table-striped no-wrap">
                            <thead class="thead-dark">
                            <tr>
{{--                                <th>Purchase Request ID</th>--}}
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Specification</th>
                                <th>Further Details</th>

                                <th>Quota Assigned</th>
                                {{--                                <th>Quota Availed</th>--}}
                                <th>Quota Remaining</th>
                                <th>Indent Date</th>
                                <th>Requested Qty</th>
                                <th>Issued Qty</th>
                                <th>Status</th>
{{--                                <th>Remaining Qty</th>--}}

                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $key = 1;
                            @endphp
                            @foreach($indent as $key=>$item)
                                <tr>
                                    {{--                           <td>{{$key++}}</td>--}}
{{--                                    <td>{{$item->purchase_req_id}}</td>--}}
                                    <td>{{$item->product_code}}</td>
                                    {{--                            <td>{{date('d-M-Y', strtotime($indent->ind_date))}}</td>--}}
                                    <td>{{$item->product_name}}</td>
                                    <td>{{$item->specs}}</td>
                                    <td>{{$item->other_details}}</td>

                                    <td>{{$item->allowed_qty}}</td>
                                    {{--                                    <td>{{$monthly_count[$key]}}</td>--}}
                                    <td>{{$item->allowed_qty - $monthly_count[$key]}}</td>
                                    <td>{{date('d-M-Y', strtotime($item->ind_date))}}</td>
                                    <td>{{$item->qty}}</td>
                                    <td>{{$item->issued_qty}}</td>
                                    <td>{{$item->status}}</td>
{{--                                    <td>{{$item->remaining_qty}}</td>--}}

                                    <td class="">
                                        <form class="w-50 mb-1" action="{{route('indent.update')}}" method="POST">
                                            @csrf
                                            <input
                                                {{$item->status == 'Partially Completed' || $item->status == 'Completed' || $item->status == 'Purchase Request' ? 'disabled' : '' }}
                                                type="number" class="w-50 mr-3" name="issued_qty" onkeyup="checkqty(this,{{$item->qty}})" max="{{$item->qty}}" required style="border-radius: 4px;">
                                            <input type="hidden" name = "request_item_id" class="form-control w-25 mr-3" value="{{$item->id}}">
                                            <input type="hidden" name = "indent_id" class="form-control w-25 mr-3" value="{{$indent[0]->indent_id}}">

                                            <button
                                                {{$item->status == 'Partially Completed' || $item->status == 'Completed' || $item->status == 'Purchase Request' ? 'disabled' : '' }}
{{--                                                {{$item->purchase_status == null || $item->purchase_status == 0 ? 'disabled' : '' }}--}}
                                                type="submit" class="btn btn-sm btn-primary">
                                                Issue
                                            </button>
                                        </form>
                                        <form class="w-50 mb-2" action="{{route('pur_req_store')}}" method="POST">
                                            @csrf
                                            <input type="number" class="w-50 mr-3" name="req_qty" onkeyup="checkqty(this,{{$item->qty}})" max="{{$item->qty}}" required style="border-radius: 4px;">

                                            <input type="hidden" name = "request_item_id" class="form-control w-25 mr-3" value="{{$item->id}}">
                                            <input type="hidden" name = "request_id" class="form-control w-25 mr-3" value="{{$indent[0]->indent_id}}">
                                            <input type="hidden" name = "emp_id" class="form-control w-25 mr-3" value="{{$indent[0]->emp_id}}">
                                            <button
                                                {{$item->status == 'Completed' || $item->status == 'Purchase Request' ? 'disabled' : '' }}
                                                {{--                                                {{$item->purchase_status == null || $item->purchase_status == 0 ? 'disabled' : '' }}--}}
                                                type="submit" class="btn btn-sm btn-primary">
                                                Purchase Request
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="col-md-12">
                    <h4>New Indent Requests</h4>
                    <div class="table-responsive m-t-40">
                        <table class="table display table-bordered table-striped no-wrap">
                            <thead class="thead-dark">
                            <tr>
                                <th>Product Name</th>
                                <th>Requested Qty</th>
                                <th>Purchased Qty</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $key = 1;
                            @endphp
                            @foreach($get_indent_p_req as $key=>$item)
                                <tr>
                                    <td>{{$item->product_name}}</td>
                                    <td>{{$item->r_qty}}</td>
                                    <td>{{$item->p_qty}}</td>
                                    <td>{{date('d-M-Y', strtotime($item->created_at))}}</td>
                                    <td>{{$item->status}}</td>
                                    <td class="">
                                        <form class="w-50 mb-2" action="{{route('pur_req_store')}}" method="POST">
                                            @csrf
                                            <input type="number" class="w-50 mr-3" name="req_qty" onkeyup="checkqty(this,{{$item->r_qty}})" max="{{$item->r_qty}}" required style="border-radius: 4px;">
                                            <input type="hidden" name="other_request" value="1">
                                            <input type="hidden" name="emp_id" value="{{$item->emp_id}}">
                                            <input type="hidden" name="product_name" value="{{$item->product_name}}">
                                            <input type="hidden" name = "request_item_id" class="form-control w-25 mr-3" value="{{$item->id}}">
                                            <button
                                                {{$item->status == 'Partially Completed' || $item->status == 'Completed' || $item->status == 'Purchase Request' ? 'disabled' : '' }}
                                                {{--                                                {{$item->purchase_status == null || $item->purchase_status == 0 ? 'disabled' : '' }}--}}
                                                type="submit" class="btn btn-sm btn-primary">
                                                Purchase Request
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')
    <script>

        function checkqty(val, qty) {
        if (val.value > qty) {
            alert('Value must be less than or equal to requested quantity !')
            val.value = '';
        }
        }
    </script>
@endsection
