@extends('layout.main')
@section('title','Purchase Request Edit')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Purchase Request Edit</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Purchase Request Edit</li>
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
                                <th>Request ID</th>
                                <th>Indent ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Finance Status</th>
                                <th>Finance Approved Date</th>
                                <th>Request Status</th>

                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $key = 1;
                            @endphp

                            @foreach($purchase_request as $item)
                                <tr>
                                    {{--                           <td>{{$key++}}</td>--}}
                                    <td>{{$item->id}}</td>
                                    <td>{{$item->indent_id}}</td>
                                    {{--                            <td>{{date('d-M-Y', strtotime($indent->ind_date))}}</td>--}}
                                    <td>{{$item->emp_name}} -- {{$item->emp_id}}</td>
                                    <td>{{$item->department_short_name}}</td>
                                    <td>{{$item->product_code}}</td>
                                    <td>{{$item->product_name}}</td>
                                    <td>{{$item->finance_status == 1 ? 'Approved' : '-'}}</td>
                                    <td>{{date("d-M-Y H:i:s",strtotime($item->finance_approved_at))}}</td>

                                    <td>{{$item->req_status}}</td>
                                    {{--                           <td>{{$indent->stage}}</td>--}}
                                    {{--                            <td>--}}
                                    {{--                                @if( $indent->status == "Partially Completed" )--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-info">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Pending")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-warning">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Completed")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-success">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Cancelled")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-danger">{{$indent->status}}</span>--}}
                                    {{--                                @endif--}}
                                    {{--                            </td>--}}

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <form action="{{route('finApproval')}}" method="POST" style="{{$purchase_request[0]->finance_status == 1 ? 'display: none' : ''}}">
                        @csrf
                        <input type="hidden" name="id" value="{{$purchase_request[0]->id}}">

                        <button type="submit" class="btn btn-primary float-right mt-2">Finance Approve</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <h4>Request Notes</h4>
                    <form action="{{route('noteStore')}}" method="POST">
                        @csrf
                        <input type="hidden" value="{{$purchase_request[0]->id}}" name="pr_id" >
                        <textarea name="note" class="form-control" id="" rows="3" required placeholder="Add Your Request Note"></textarea>
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                    <div style="display: block;height: 180px;margin-top: 20px;overflow-y: scroll;">
                        @foreach($purchase_request_notes as $item)

                        <div class="mt-3" style="background: #e0e0e0;padding: 5px 10px;border-radius: 10px;">
                            <span>{{$item->emp_name}}</span>
                            <hr style="margin-bottom: 0px!important; margin-top: 0px!important;">
                            <span>{{$item->note}}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-12">
                    <h4>Vendor Quote Request</h4>
                    <div class="table-responsive m-t-40">
                        <table class="table display table-bordered table-striped no-wrap">
                            <thead class="thead-dark">
                            <tr>
{{--                                <th>Purchase Request ID</th>--}}
                                <th>Name</th>
                                <th>Email</th>
                                <th>Unit Cost</th>
                                <th>Total Cost</th>
                                <th>Description</th>
                                <th>Attachment</th>
                                <th>Purchase Rec</th>
                                <th>Dean Rec</th>
                                <th>PC Approval</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $key = 1;
                            @endphp
                            @foreach($vendor_quote_request as $item)
                                <tr>
                                    {{--                           <td>{{$key++}}</td>--}}
{{--                                    <td>{{$item->purchase_req_id}}</td>--}}
                                    <td>{{$item->name}}</td>
                                    {{--                            <td>{{date('d-M-Y', strtotime($indent->ind_date))}}</td>--}}
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->unit_cost}}</td>
                                    <td>{{$item->total_cost}}</td>
                                    <td>{{$item->description}}</td>
                                    <td>
                                        <a href="{{$item->attachment}}" download>Download</a>
                                    </td>
                                    <td>
                                        {{$item->purchase_status == 1 ? 'Approved' : '-'}}
                                    </td>
                                    <td>
                                        {{$item->dean_referral == 1 ? 'Approved' : '-'}}
                                    </td>
                                    <td>
                                        {{$item->purchase_committee_status == 1 ? 'Approved' : '-'}}
                                    </td>
                                    <td>{{date("d-M-Y | h:i A",strtotime($item->created_at))}}</td>
                                    <td>{{date("d-M-Y | h:i A",strtotime($item->updated_at))}}</td>

                                    <td>
                                        <form class="mb-2" action="{{route('deanRecom')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <button
                                                {{$purchase_request[0]->finance_status == null || $purchase_request[0]->finance_status == 0 ? 'disabled' : '' }}
                                                {{$item->purchase_status == null || $item->purchase_status == 0 ? 'disabled' : '' }}
                                                type="submit" class="btn btn-primary">
                                                Dean Recommended
                                            </button>
                                        </form>
                                        <form class="mb-2" action="{{route('purchaseApprove')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <button {{$purchase_request[0]->finance_status == null || $purchase_request[0]->finance_status == 0 ? 'disabled' : '' }} type="submit" class="btn btn-primary">Purchase Approve</button>
                                        </form>
                                        <form action="{{route('pcApproval')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">

                                            <button {{$purchase_request[0]->finance_status == null || $purchase_request[0]->finance_status == 0 ? 'disabled' : '' }} type="submit" class="btn btn-primary">PC Approve</button>
                                        </form>
                                    </td>

                                    {{--                           <td>{{$indent->stage}}</td>--}}
                                    {{--                            <td>--}}
                                    {{--                                @if( $indent->status == "Partially Completed" )--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-info">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Pending")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-warning">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Completed")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-success">{{$indent->status}}</span>--}}
                                    {{--                                @elseif($indent->status == "Cancelled")--}}
                                    {{--                                    <span class="btn btn-xs btn-outline-danger">{{$indent->status}}</span>--}}
                                    {{--                                @endif--}}
                                    {{--                            </td>--}}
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

@endsection
